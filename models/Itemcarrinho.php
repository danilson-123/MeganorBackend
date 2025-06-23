<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "itemcarrinho".
 *
 * @property int $id_item
 * @property int|null $id_carrinho
 * @property int|null $id_variacao
 * @property int|null $quantidade
 *
 * @property Carrinho $carrinho
 * @property Variacaoproduto $variacao
 */
class Itemcarrinho extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'itemcarrinho';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_carrinho', 'id_variacao', 'quantidade'], 'default', 'value' => null],
            [['id_carrinho', 'id_variacao', 'quantidade'], 'integer'],
            [['id_carrinho'], 'exist', 'skipOnError' => true, 'targetClass' => Carrinho::class, 'targetAttribute' => ['id_carrinho' => 'id_carrinho']],
            [['id_variacao'], 'exist', 'skipOnError' => true, 'targetClass' => Variacaoproduto::class, 'targetAttribute' => ['id_variacao' => 'id_variacao']],
            [['quantidade'], 'integer', 'min' => 1, 'message' => 'A quantidade deve ser no mínimo 1.'],
            [['id_variacao'], 'validateProdutoDisponivel'],
            [['id_variacao'], 'validateVariacaoDoMesmoProduto'],

        ];
    }

public function validateProdutoDisponivel($attribute, $params)
{
    if ($this->id_variacao) {
        $variacao = \app\models\Variacaoproduto::findOne($this->id_variacao);
        if ($variacao && $variacao->produto && !$variacao->produto->disponivel) {
            $this->addError($attribute, 'Este produto está indisponível no momento.');
        }
    }
}

    
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Exemplo de regra de negócio: não pode excluir se item estiver marcado como "checkout iniciado"
    $pedidoEmAndamento = \app\models\Pedido::find()
        ->where(['id_cliente' => $this->carrinho->id_cliente, 'status' => 'em_processo'])
        ->exists();

    if ($pedidoEmAndamento) {
        $this->addError('id_item', 'O item está em um pedido em processo e não pode ser removido.');
        return false;
    }

    return true;
}

public function fields()
{
    return [
        'id_item',
        'id_variacao',
        'quantidade',
       'preco_unitario' => function () {
    $produto = $this->getProdutoRelacionado();
    if (!$produto) return 0.0;

    // Aplica desconto base e promocional, se houver
    if ($produto->em_promocao && $produto->percentual_desconto > 0) {
        return (float) $produto->getPrecoPromocionalCalculado();
    }

    // Caso contrário, aplica apenas desconto base (se houver)
    return (float) $produto->getPrecoComDescontoBase();
},

'subtotal' => function () {
    $produto = $this->getProdutoRelacionado();
    if (!$produto) return 0.0;

    $preco = $produto->em_promocao && $produto->percentual_desconto > 0
        ? (float) $produto->getPrecoPromocionalCalculado()
        : (float) $produto->getPrecoComDescontoBase();

    return round($this->quantidade * $preco, 2);
},



        'produto' => function () {
    $produto = $this->getProdutoRelacionado();

    return [
        'nome' => $produto?->nome,
        'imagem' => $produto && $produto->imagem
            ? Yii::$app->request->hostInfo . '/' . ltrim($produto->imagem, '/')
            : null,
        'cor' => $this->variacao?->cor ?? null,
        'tamanho' => $this->variacao?->tamanho ?? null,
        'em_promocao' => (bool) $produto?->em_promocao,
        'preco_promocional' => $produto?->getPrecoPromocionalCalculado(),
        'preco_com_desconto_base' => $produto?->getPrecoComDescontoBase(),
        'percentual_desconto' => $produto?->percentual_desconto,
        'desconto_base' => $produto?->desconto_base,
    ];
}

    ];
}

/**
 * Produto relacionado via variação ou fallback direto para produtos sem variação.
 */
public function getProdutoRelacionado()
{
    if ($this->id_variacao !== null && $this->variacao && $this->variacao->produto) {
        return $this->variacao->produto;
    }

    if ($this->id_produto !== null) {
        return \app\models\Produto::findOne($this->id_produto);
    }

    return null;
}




public function validateVariacaoDoMesmoProduto($attribute, $params)
{
    if ($this->id_variacao && $this->id_item) {
        $itemOriginal = self::findOne($this->id_item);

        if ($itemOriginal && $itemOriginal->variacao && $this->variacao) {
            $produtoOriginal = $itemOriginal->variacao->id_produto;
            $produtoNovo = $this->variacao->id_produto;

            if ($produtoOriginal !== $produtoNovo) {
                $this->addError($attribute, 'A nova variação não pertence ao mesmo produto do item original.');
            }
        }
    }
}


public function scenarios()
{
    $scenarios = parent::scenarios();
    $scenarios[self::SCENARIO_DEFAULT] = ['quantidade', 'id_variacao']; // permite alterar os dois
    return $scenarios;
}
    
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_item' => 'Id Item',
            'id_carrinho' => 'Id Carrinho',
            'id_variacao' => 'Id Variacao',
            'quantidade' => 'Quantidade',
        ];
    }

    /**
     * Gets query for [[Carrinho]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarrinho()
    {
        return $this->hasOne(Carrinho::class, ['id_carrinho' => 'id_carrinho']);
    }

    /**
     * Gets query for [[Variacao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVariacao()
    {
        return $this->hasOne(Variacaoproduto::class, ['id_variacao' => 'id_variacao']);
    }

    public function getProduto()
{
    return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
}

}
