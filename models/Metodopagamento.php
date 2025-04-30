<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "metodopagamento".
 *
 * @property int $id_metodo
 * @property string $nome
 * @property int|null $ativo
 *
 * @property Pedido[] $pedidos
 */
class Metodopagamento extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'metodopagamento';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['ativo'], 'default', 'value' => 1],
            [['nome'], 'required'],
            [['ativo'], 'integer'],
            [['nome'], 'string', 'max' => 50],
            ['nome', 'match', 'pattern' => '/^[\p{L}\s0-9\-]+$/u', 'message' => 'O nome só pode conter letras, números, espaços e traços.'], // Validação extra
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        // Se há pedidos associados, não permite apagar
        if ($this->getPedidos()->exists()) {
            $this->addError('id_metodo', 'Este método de pagamento está associado a pedidos e não pode ser excluído.');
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
            'id_metodo' => 'Id Metodo',
            'nome' => 'Nome',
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
        return $this->hasMany(Pedido::class, ['id_metodo' => 'id_metodo']);
    }

    /**
 * Retorna a quantidade de pedidos associados a este método.
 * @return int
 */
public function getTotalPedidos()
{
    return $this->getPedidos()->count();
}


}
