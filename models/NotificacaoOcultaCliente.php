<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "notificacao_oculta_cliente".
 *
 * @property int $id
 * @property int $id_notificacao
 * @property int $id_cliente
 * @property string|null $ocultada_em
 *
 * @property Cliente $cliente
 * @property Notificacao $notificacao
 */
class NotificacaoOcultaCliente extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notificacao_oculta_cliente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_notificacao', 'id_cliente'], 'required'],
            [['id_notificacao', 'id_cliente'], 'integer'],
            [['ocultada_em'], 'safe'],
            [['id_notificacao', 'id_cliente'], 'unique', 'targetAttribute' => ['id_notificacao', 'id_cliente']],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['id_notificacao'], 'exist', 'skipOnError' => true, 'targetClass' => Notificacao::class, 'targetAttribute' => ['id_notificacao' => 'id_notificacao']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_notificacao' => 'Id Notificacao',
            'id_cliente' => 'Id Cliente',
            'ocultada_em' => 'Ocultada Em',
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
     * Gets query for [[Notificacao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacao()
    {
        return $this->hasOne(Notificacao::class, ['id_notificacao' => 'id_notificacao']);
    }

}
