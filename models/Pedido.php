<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "pedido".
 *
 * @property int $id_pedido
 * @property int|null $id_cliente
 * @property string|null $data_pedido
 * @property string|null $status
 * @property float|null $total
 * @property int|null $id_endereco
 * @property int|null $id_metodo
 * @property int|null $id_envio
 * @property int|null $pagamento_confirmado
 * @property string|null $data_confirmacao_pagamento
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Cliente $cliente
 * @property Endereco $endereco
 * @property Metodoenvio $envio
 * @property Instalacao[] $instalacaos
 * @property Itempedido[] $itempedidos
 * @property Metodopagamento $metodo
 */
class Pedido extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pedido';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'data_pedido', 'status', 'total', 'id_endereco', 'id_metodo', 'id_envio', 'data_confirmacao_pagamento'], 'default', 'value' => null],
            [['pagamento_confirmado'], 'default', 'value' => 0],
            [['id_cliente', 'id_endereco', 'id_metodo', 'id_envio', 'pagamento_confirmado'], 'integer'],
            [['data_pedido', 'data_confirmacao_pagamento', 'created_at', 'updated_at'], 'safe'],
            [['total'], 'number'],
            [['status'], 'string', 'max' => 50],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['id_endereco'], 'exist', 'skipOnError' => true, 'targetClass' => Endereco::class, 'targetAttribute' => ['id_endereco' => 'id_endereco']],
            [['id_metodo'], 'exist', 'skipOnError' => true, 'targetClass' => Metodopagamento::class, 'targetAttribute' => ['id_metodo' => 'id_metodo']],
            [['id_envio'], 'exist', 'skipOnError' => true, 'targetClass' => Metodoenvio::class, 'targetAttribute' => ['id_envio' => 'id_envio']],
            [['id_endereco', 'id_metodo'], 'required', 'when' => function($model) {
                return Yii::$app->user->identity->perfil === 'cliente';
            }, 'whenClient' => "function (attribute, value) {
                return $('#user-perfil').val() === 'cliente';
            }", 'message' => 'Este campo é obrigatório para clientes.'],
        ];
    }
    public function beforeValidate()
    {
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $this->status = 'Pendente'; // status fixo inicial
            $this->pagamento_confirmado = 0;
            $this->data_confirmacao_pagamento = null;
        }
    
        return parent::beforeValidate();
    }
    public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Não excluir se tiver itens vinculados
    if ($this->getItempedidos()->exists()) {
        $this->addError('id_pedido', 'Este pedido possui itens e não pode ser excluído.');
        return false;
    }

    // Não excluir se houver instalação associada
    if ($this->getInstalacaos()->exists()) {
        $this->addError('id_pedido', 'Este pedido possui uma instalação agendada.');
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
            'id_pedido' => 'Id Pedido',
            'id_cliente' => 'Id Cliente',
            'data_pedido' => 'Data Pedido',
            'status' => 'Status',
            'total' => 'Total',
            'id_endereco' => 'Id Endereco',
            'id_metodo' => 'Id Metodo',
            'id_envio' => 'Id Envio',
            'pagamento_confirmado' => 'Pagamento Confirmado',
            'data_confirmacao_pagamento' => 'Data Confirmacao Pagamento',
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
     * Gets query for [[Endereco]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEndereco()
    {
        return $this->hasOne(Endereco::class, ['id_endereco' => 'id_endereco']);
    }

    /**
     * Gets query for [[Envio]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEnvio()
    {
        return $this->hasOne(Metodoenvio::class, ['id_envio' => 'id_envio']);
    }

    /**
     * Gets query for [[Instalacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInstalacaos()
    {
        return $this->hasMany(Instalacao::class, ['id_pedido' => 'id_pedido']);
    }

    /**
     * Gets query for [[Itempedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItempedidos()
    {
        return $this->hasMany(Itempedido::class, ['id_pedido' => 'id_pedido']);
    }

    /**
     * Gets query for [[Metodo]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMetodo()
    {
        return $this->hasOne(Metodopagamento::class, ['id_metodo' => 'id_metodo']);
    }

}
