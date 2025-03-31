<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "itempedido".
 *
 * @property int $id_item
 * @property int|null $id_pedido
 * @property int|null $id_variacao
 * @property int|null $quantidade
 * @property float|null $preco_unitario
 *
 * @property Pedido $pedido
 * @property Variacaoproduto $variacao
 */
class Itempedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'itempedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pedido', 'id_variacao', 'quantidade', 'preco_unitario'], 'default', 'value' => null],
            [['id_pedido', 'id_variacao', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
            [['id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::class, 'targetAttribute' => ['id_pedido' => 'id_pedido']],
            [['id_variacao'], 'exist', 'skipOnError' => true, 'targetClass' => Variacaoproduto::class, 'targetAttribute' => ['id_variacao' => 'id_variacao']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_item' => 'Id Item',
            'id_pedido' => 'Id Pedido',
            'id_variacao' => 'Id Variacao',
            'quantidade' => 'Quantidade',
            'preco_unitario' => 'Preco Unitario',
        ];
    }

    /**
     * Gets query for [[Pedido]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedido()
    {
        return $this->hasOne(Pedido::class, ['id_pedido' => 'id_pedido']);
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
