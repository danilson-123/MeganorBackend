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
            [['id_variacao'], 'validateEstoqueDisponivel'], // NOVA regra personalizada
        ];
    }
    public function validateEstoqueDisponivel($attribute, $params)
    {
        if ($this->id_variacao && $this->quantidade) {
            $variacao = \app\models\Variacaoproduto::findOne($this->id_variacao);
            if ($variacao && $variacao->produto && $this->quantidade > $variacao->produto->stock) {
                $this->addError($attribute, 'Estoque insuficiente para essa quantidade.');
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

}
