<?php
namespace app\models;

use Yii;

/**
 * This is the model class for table "interesse_produto".
 */
class InteresseProduto extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'interesse_produto';
    }

    public function rules()
    {
        return [
            [['id_cliente', 'id_produto'], 'required'],
            [['id_cliente', 'id_produto'], 'integer'],
            [['data_interesse'], 'safe'],
            [['notificado'], 'boolean'],
        ];
    }

    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id_cliente' => 'id_cliente']);
    }

    public function getProduto()
    {
        return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
    }
}
