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
            [['nome'], 'required'],
[['nome'], 'unique'],
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        // VERIFICAÇÃO DE DEPENDÊNCIA: se há pedidos associados, não pode excluir
        $temPedidos = $this->getPedidos()->exists();
    
        if ($temPedidos) {
            $this->addError('id_envio', 'Este método de envio está associado a pedidos e não pode ser excluído.');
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

    /**
 * Retorna a contagem de pedidos associados a este método de envio.
 * @return int
 */
public function getTotalPedidos()
{
    return $this->getPedidos()->count();
}

/**
 * Retorna o ID do primeiro pedido associado, ou null se não existir.
 * @return int|null
 */
public function getPrimeiroPedidoId()
{
    return $this->pedidos[0]->id_pedido ?? null;
}


}
