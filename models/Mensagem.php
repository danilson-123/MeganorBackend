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
            [['conteudo', 'resposta'], 'string'],
            [['data_envio', 'data_resposta'], 'safe'],
            [['assunto'], 'string', 'max' => 100],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['conteudo'], 'string', 'min' => 10], // Validação extra: mínimo de 10 caracteres
            [['assunto', 'conteudo'], 'required'], // Assunto obrigatório
            [['respondido', 'id_cliente', 'id_funcionario_respondeu'], 'integer'],
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        // Não permitir exclusão se já tiver sido respondida
        if ($this->respondido) {
            $this->addError('id_mensagem', 'Esta mensagem já foi respondida e não pode ser excluída.');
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

    /**
 * Nome do cliente (atalho com tratamento de null).
 * @return string|null
 */
public function getNomeCliente()
{
    return $this->cliente->nome ?? null;
}

}
