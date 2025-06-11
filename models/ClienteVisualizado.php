<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cliente_visualizado".
 *
 * @property int $id
 * @property int $cliente_id
 * @property int $funcionario_id
 * @property string|null $visualizado_em
 *
 * @property Cliente $cliente
 * @property Funcionario $funcionario
 */
class ClienteVisualizado extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'cliente_visualizado';
    }

    public function rules()
    {
        return [
            [['cliente_id', 'funcionario_id'], 'required'],
            [['cliente_id', 'funcionario_id'], 'integer'],
            [['visualizado_em'], 'safe'],
            [['cliente_id'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['cliente_id' => 'id_cliente']],
            [['funcionario_id'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['funcionario_id' => 'id_funcionario']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'cliente_id' => 'Cliente',
            'funcionario_id' => 'Funcionário',
            'visualizado_em' => 'Visualizado Em',
        ];
    }

    /**
     * Gets query for [[Cliente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id_cliente' => 'cliente_id']);
    }

    /**
     * Gets query for [[Funcionario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'funcionario_id']);
    }
}
