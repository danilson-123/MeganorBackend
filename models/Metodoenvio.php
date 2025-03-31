<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "metodoenvio".
 *
 * @property int $id_envio
 * @property string|null $nome
 * @property string|null $prazo_estimado
 * @property int|null $ativo
 *
 * @property Pedido[] $pedidos
 */
class Metodoenvio extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'metodoenvio';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'prazo_estimado'], 'default', 'value' => null],
            [['ativo'], 'default', 'value' => 1],
            [['ativo'], 'integer'],
            [['nome', 'prazo_estimado'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_envio' => 'Id Envio',
            'nome' => 'Nome',
            'prazo_estimado' => 'Prazo Estimado',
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
        return $this->hasMany(Pedido::class, ['id_envio' => 'id_envio']);
    }

}
