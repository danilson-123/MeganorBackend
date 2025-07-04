<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "carrinho".
 *
 * @property int $id_carrinho
 * @property int|null $id_cliente
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Cliente $cliente
 * @property Itemcarrinho[] $itemcarrinhos
 */
class Carrinho extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'carrinho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente'], 'default', 'value' => null],
            [['id_cliente'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['id_cliente'], 'validateCarrinhoDuplicado'],
             [['id_temp'], 'string', 'max' => 64],
             [['id_cliente', 'id_temp'], 'unique', 'targetAttribute' => ['id_cliente', 'id_temp']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_carrinho' => 'Id Carrinho',
            'id_cliente' => 'Id Cliente',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
/**
 * Valida se o cliente já tem carrinho em aberto
 */
public function validateCarrinhoDuplicado($attribute, $params)
{
    if ($this->id_cliente) {
        $exists = Carrinho::find()
            ->where(['id_cliente' => $this->id_cliente])
            ->andWhere(['<>', 'id_carrinho', $this->id_carrinho]) // excluir o atual (caso edição)
            ->exists();

        if ($exists) {
            $this->addError($attribute, 'Você já possui um carrinho ativo.');
        }
    }
}

/**
 * Impede remoção se houver itens vinculados
 */
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if ($this->getItemcarrinhos()->exists()) {
        $this->addError('id_carrinho', 'Este carrinho contém itens e não pode ser excluído.');
        return false;
    }

    return true;
}
public function fields()
{
    $fields = parent::fields();

    $fields['itens'] = fn() => array_map(
        fn($item) => $this->formatarItemCarrinho($item),
        $this->itemcarrinhos
    );

    $fields['total'] = fn() => $this->calcularTotal();
    $fields['totalComIva'] = fn() => $this->getTotalComIva();
    $fields['taxaEnvio'] = fn() => $this->getTaxaEnvio();
    $fields['totalFinal'] = fn() => $this->getTotalFinal();

    return $fields;
}

/**
 * Formata os dados de um item do carrinho, incluindo promoções e imagem.
 */
private function formatarItemCarrinho(Itemcarrinho $item): array
{
    $produto = $item->getProdutoRelacionado();

   
    $preco = $produto?->preco ?? 0;

    if ($produto && $produto->desconto_base > 0) {
        $preco *= (1 - $produto->desconto_base / 100);
    }

    if ($produto && $produto->em_promocao && $produto->percentual_desconto > 0) {
        $preco *= (1 - $produto->percentual_desconto / 100);
    }

    $preco = round($preco, 2);

    return [
        'id_item' => $item->id_item,
        'id_variacao' => $item->id_variacao,
        'quantidade' => $item->quantidade,
        'preco_unitario' => $preco,
        'subtotal' => $preco * $item->quantidade,
        'produto' => [
            'nome' => $produto?->nome,
            'imagem' => $produto && $produto->imagem
                ? Yii::$app->request->hostInfo . '/' . ltrim($produto->imagem, '/')
                : null,
            'cor' => $item->variacao?->cor ?? null,
            'tamanho' => $item->variacao?->tamanho ?? null,
            'em_promocao' => (bool) ($produto->em_promocao ?? false),
            'preco_promocional' => $produto?->getPrecoPromocionalCalculado(),
            'preco_com_desconto_base' => $produto?->getPrecoComDescontoBase(),
            'desconto_base' => (float) $produto?->desconto_base ?? 0,
            'percentual_desconto' => (float) $produto?->percentual_desconto ?? 0,
        ],
    ];
}



/**
 * Retorna o preço com ou sem promoção aplicado.
 */
private function obterPrecoFinal(?Produto $produto): float
{
    if (!$produto) {
        return 0.0;
    }

    return $produto->em_promocao && $produto->preco_promocional !== null
        ? (float) $produto->preco_promocional
        : (float) $produto->preco;
}

/**
 * Soma total bruto (sem IVA) do carrinho.
 */
private function calcularTotal(): float
{
    return array_reduce($this->itemcarrinhos, function ($carry, $item) {
        $preco = $this->obterPrecoFinal($item->variacao->produto ?? null);
        return $carry + ($preco * $item->quantidade);
    }, 0.0);
}



    /**
     * Gets query for [[Cliente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Itemcarrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItemcarrinhos()
    {
        return $this->hasMany(Itemcarrinho::class, ['id_carrinho' => 'id_carrinho']);
    }

    /**
 * Retorna todos os produtos presentes no carrinho, via variações.
 * 
 * @return Produto[]
 */
public function getProdutos()
{
    return Produto::find()
        ->joinWith('variacaoprodutos')
        ->where(['variacaoproduto.id_variacao' => 
            \yii\helpers\ArrayHelper::getColumn($this->itemcarrinhos, 'id_variacao')
        ])
        ->all();
}

public function getTotalComIva()
{
    $total = 0;
    $cliente = $this->cliente;

    foreach ($this->itemcarrinhos as $item) {
        $produto = $item->variacao->produto ?? null;

        if ($produto) {
            $precoBase = $produto->preco;

            // ✅ Aplica desconto base
            if ($produto->desconto_base > 0) {
                $precoBase *= (1 - $produto->desconto_base / 100);
            }

            // ✅ Aplica desconto promocional, se tiver
            if ($produto->em_promocao && $produto->percentual_desconto > 0) {
                $precoBase *= (1 - $produto->percentual_desconto / 100);
            }

            // ✅ Aplica IVA
            $precoComIva = $precoBase * 1.23;

            // ✅ Se cliente profissional, aplica desconto
            if (
                $cliente &&
                $cliente->perfil === 'cliente_profissional' &&
                $cliente->desconto_percentual > 0
            ) {
                $precoComIva *= (1 - $cliente->desconto_percentual / 100);
            }

            $total += round($precoComIva, 2) * $item->quantidade;
        }
    }

    return round($total, 2);
}



public function getPesoTotal()
{
    $peso = 0;
    foreach ($this->itemcarrinhos as $item) {
        $produto = $item->variacao->produto ?? null;
        if ($produto) {
            $peso += $produto->peso * $item->quantidade;
        }
    }
    return round($peso, 2);
}

public function getTaxaEnvio()
{
    $peso = $this->getPesoTotal();

    if ($peso <= 1) {
        return 3.00;
    } elseif ($peso <= 5) {
        return 5.00;
    } elseif ($peso <= 10) {
        return 8.00;
    } elseif ($peso <= 20) {
        return 12.00;
    } elseif ($peso <= 50) {
        return 18.00;
    } elseif ($peso <= 100) {
        return 25.00;
    } elseif ($peso <= 150) {
        return 35.00;
    } elseif ($peso <= 200) {
        return 45.00;
    } else {
        return 60.00; 
    }
}


public function getTotalFinal()
{
    $totalComIva = $this->getTotalComIva();
    $taxaEnvio = $this->getTaxaEnvio();
    $cliente = $this->cliente;

    // Verifica se o cliente é profissional e tem desconto definido
    if (
        $cliente &&
        $cliente->perfil === 'cliente_profissional' &&
        $cliente->desconto_percentual > 0
    ) {
        $desconto = ($cliente->desconto_percentual / 100) * $totalComIva;
        $totalComIva -= $desconto;
    }

    return round($totalComIva + $taxaEnvio, 2);
}

}
