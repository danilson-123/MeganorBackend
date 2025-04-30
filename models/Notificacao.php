<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "notificacao".
 *
 * @property int $id_notificacao
 * @property string|null $titulo
 * @property string|null $mensagem
 * @property string|null $tipo
 * @property string|null $data_envio
 * @property int|null $lida
 * @property int|null $id_cliente
 * @property int|null $id_funcionario
 *
 * @property Cliente $cliente
 * @property Funcionario $funcionario
 */
class Notificacao extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notificacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['titulo', 'mensagem', 'tipo', 'data_envio', 'id_cliente', 'id_funcionario'], 'default', 'value' => null],
            [['lida'], 'default', 'value' => 0],
            [['mensagem'], 'string'],
            [['data_envio'], 'safe'],
            [['lida', 'id_cliente', 'id_funcionario'], 'integer'],
            [['titulo'], 'string', 'max' => 100],
            [['tipo'], 'string', 'max' => 50],
            [['id_cliente', 'id_funcionario'], 'validateAssociacao'],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['id_funcionario'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['id_funcionario' => 'id_funcionario']],
            [['titulo', 'mensagem'], 'required'],
            ['tipo', 'in', 'range' => ['promoção', 'encomenda', 'sistema', 'mensagem'], 'message' => 'Tipo inválido.'],
            [['id_referencia'], 'integer'],

              
        ];
    }
/**
 * Validação personalizada: Deve ter cliente OU funcionário associado
 */
public function validateAssociacao($attribute, $params)
{
    if (empty($this->id_cliente) && empty($this->id_funcionario)) {
        $this->addError('id_cliente', 'A notificação deve estar associada a um cliente ou a um funcionário.');
        $this->addError('id_funcionario', 'A notificação deve estar associada a um cliente ou a um funcionário.');
    }
}
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Regra: se a notificação já foi lida, não pode ser apagada
    if ((int)$this->lida === 1) {
        $this->addError('id_notificacao', 'Esta notificação já foi lida e não pode ser apagada.');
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
            'id_notificacao' => 'Id Notificacao',
            'titulo' => 'Titulo',
            'mensagem' => 'Mensagem',
            'tipo' => 'Tipo',
            'data_envio' => 'Data Envio',
            'lida' => 'Lida',
            'id_cliente' => 'Id Cliente',
            'id_funcionario' => 'Id Funcionario',
            'id_referencia' => 'Referência',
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
     * Gets query for [[Funcionario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'id_funcionario']);
    }

    /**
 * Nome do cliente associado à notificação.
 * @return string|null
 */
public function getNomeCliente()
{
    return $this->cliente->nome ?? null;
}

/**
 * Nome do funcionário associado à notificação.
 * @return string|null
 */
public function getNomeFuncionario()
{
    return $this->funcionario->nome ?? null;
}

}
