<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "produto_desconto_cliente".
 *
 * @property int $id
 * @property int $id_produto
 * @property int $id_cliente
 * @property float $percentual_desconto
 * @property string $created_at
 *
 * @property Produto $produto
 * @property Cliente $cliente
 */
class ProdutoDescontoCliente extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'produto_desconto_cliente';
    }

    public function rules()
    {
        return [
            [['id_produto', 'id_cliente'], 'required'],
            [['id_produto', 'id_cliente'], 'integer'],
            [['percentual_desconto'], 'number', 'min' => 0, 'max' => 100],
            [['created_at'], 'safe'],
            [['id_produto', 'id_cliente'], 'unique', 'targetAttribute' => ['id_produto', 'id_cliente'], 'message' => 'Já existe desconto personalizado para esse cliente e produto.'],
            [['id_produto'], 'exist', 'skipOnError' => true, 'targetClass' => Produto::class, 'targetAttribute' => ['id_produto' => 'id_produto']],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
        ];
    }

    public function getProduto()
    {
        return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
    }

    public function getCliente()
    {
        return $this->hasOne(Cliente::class, ['id_cliente' => 'id_cliente']);
    }
}
