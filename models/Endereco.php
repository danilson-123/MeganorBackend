<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "endereco".
 *
 * @property int $id_endereco
 * @property int|null $id_cliente
 * @property string|null $rua
 * @property string|null $cidade
 * @property string|null $codigo_postal
 * @property string|null $pais
 *
 * @property Cliente $cliente
 * @property Pedido[] $pedidos
 */
class Endereco extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'endereco';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'rua', 'cidade', 'codigo_postal', 'pais'], 'default', 'value' => null],
            [['id_cliente'], 'integer'],
            [['rua'], 'string', 'max' => 150],
            [['cidade'], 'string', 'max' => 100],
            [['codigo_postal'], 'string', 'max' => 20],
            [['pais'], 'string', 'max' => 50],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['rua', 'cidade', 'codigo_postal', 'pais'], 'required'],
        ];
    }
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    foreach ($this->pedidos as $pedido) {
        if (in_array($pedido->status, ['pendente', 'confirmado', 'enviado'])) {
            $this->addError('id_endereco', 'Este endereço está vinculado a um pedido ativo e não pode ser apagado.');
            return false;
        }
    }

    return true;
}


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_endereco' => 'Id Endereco',
            'id_cliente' => 'Id Cliente',
            'rua' => 'Rua',
            'cidade' => 'Cidade',
            'codigo_postal' => 'Codigo Postal',
            'pais' => 'Pais',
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
     * Gets query for [[Pedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedidos()
    {
        return $this->hasMany(Pedido::class, ['id_endereco' => 'id_endereco']);
    }

}
