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

    $fields['itens'] = function () {
        return array_map(function ($item) {
            $produto = $item->variacao->produto ?? null;

            return [
                'id_item' => $item->id_item,
                'id_variacao' => $item->id_variacao,
                'quantidade' => $item->quantidade,
                'preco_unitario' => $produto->preco ?? null,
                'subtotal' => ($produto->preco ?? 0) * $item->quantidade,
                'produto' => [
                    'nome' => $produto->nome ?? null,
                    'imagem' => isset($produto->imagem)
                        ? \Yii::$app->request->hostInfo . '/' . ltrim($produto->imagem, '/')
                        : null,
                    'cor' => $item->variacao->cor ?? null,
                    'tamanho' => $item->variacao->tamanho ?? null,
                ]
            ];
        }, $this->itemcarrinhos);
    };

    $fields['total'] = function () {
        return array_reduce($this->itemcarrinhos, function ($carry, $item) {
            $preco = $item->variacao->produto->preco ?? 0;
            return $carry + ($preco * $item->quantidade);
        }, 0);
    };

    $fields['totalComIva'] = function () {
        return $this->getTotalComIva();
    };

    $fields['taxaEnvio'] = function () {
        return $this->getTaxaEnvio();
    };

    $fields['totalFinal'] = function () {
        return $this->getTotalFinal();
    };

    return $fields;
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
    foreach ($this->itemcarrinhos as $item) {
        $produto = $item->variacao->produto ?? null;
        if ($produto) {
            $total += $produto->getPrecoComIva() * $item->quantidade;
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
