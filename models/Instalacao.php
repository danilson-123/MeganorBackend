<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "instalacao".
 *
 * @property int $id_instalacao
 * @property int|null $id_pedido
 * @property string|null $data_agendada
 * @property string|null $status
 * @property int|null $concluida
 *
 * @property Pedido $pedido
 */
class Instalacao extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'instalacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pedido', 'data_agendada', 'status'], 'default', 'value' => null],
            [['concluida'], 'default', 'value' => 0],
            [['id_pedido', 'concluida'], 'integer'],
            [['data_agendada'], 'safe'],
            [['status'], 'string', 'max' => 50],
            [['id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::class, 'targetAttribute' => ['id_pedido' => 'id_pedido']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_instalacao' => 'Id Instalacao',
            'id_pedido' => 'Id Pedido',
            'data_agendada' => 'Data Agendada',
            'status' => 'Status',
            'concluida' => 'Concluida',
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

}
