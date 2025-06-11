<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mensagem_oculta_cliente".
 *
 * @property int $id
 * @property int $id_mensagem
 * @property int $id_cliente
 * @property string|null $ocultada_em
 *
 * @property Mensagem $mensagem
 * @property Cliente $cliente
 */
class MensagemOcultaCliente extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'mensagem_oculta_cliente';
    }

    public function rules()
    {
        return [
            [['id_mensagem', 'id_cliente'], 'required'],
            [['id_mensagem', 'id_cliente'], 'integer'],
            [['ocultada_em'], 'safe'],
            [['id_mensagem', 'id_cliente'], 'unique', 'targetAttribute' => ['id_mensagem', 'id_cliente']],
            [['id_mensagem'], 'exist', 'skipOnError' => true, 'targetClass' => Mensagem::class, 'targetAttribute' => ['id_mensagem' => 'id_mensagem']],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_mensagem' => 'ID da Mensagem',
            'id_cliente' => 'ID do Cliente',
            'ocultada_em' => 'Data de Ocultação',
        ];
    }

    public function getMensagem()
    {
        return $this->hasOne(Mensagem::class, ['id_mensagem' => 'id_mensagem']);
    }

    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id_cliente' => 'id_cliente']);
    }
}
