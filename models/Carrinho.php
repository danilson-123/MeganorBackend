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

}
