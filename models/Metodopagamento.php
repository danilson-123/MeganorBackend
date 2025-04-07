<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "metodopagamento".
 *
 * @property int $id_metodo
 * @property string $nome
 * @property int|null $ativo
 *
 * @property Pedido[] $pedidos
 */
class Metodopagamento extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'metodopagamento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativo'], 'default', 'value' => 1],
            [['nome'], 'required'],
            [['ativo'], 'integer'],
            [['nome'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_metodo' => 'Id Metodo',
            'nome' => 'Nome',
            'ativo' => 'Ativo',
        ];
    }

    /**
     * Gets query for [[Pedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedidos()
    {
        return $this->hasMany(Pedido::class, ['id_metodo' => 'id_metodo']);
    }

}
