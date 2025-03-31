<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mensagem".
 *
 * @property int $id_mensagem
 * @property int|null $id_cliente
 * @property string|null $assunto
 * @property string|null $conteudo
 * @property string|null $data_envio
 * @property int|null $respondido
 *
 * @property Cliente $cliente
 */
class Mensagem extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mensagem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'assunto', 'conteudo', 'data_envio'], 'default', 'value' => null],
            [['respondido'], 'default', 'value' => 0],
            [['id_cliente', 'respondido'], 'integer'],
            [['conteudo'], 'string'],
            [['data_envio'], 'safe'],
            [['assunto'], 'string', 'max' => 100],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_mensagem' => 'Id Mensagem',
            'id_cliente' => 'Id Cliente',
            'assunto' => 'Assunto',
            'conteudo' => 'Conteudo',
            'data_envio' => 'Data Envio',
            'respondido' => 'Respondido',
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

}
