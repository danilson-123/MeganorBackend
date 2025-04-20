<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "produto".
 *
 * @property int $id_produto
 * @property string|null $nome
 * @property string|null $descricao
 * @property float|null $preco
 * @property int|null $stock
 * @property int|null $id_categoria
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property Categoria $categoria
 * @property Variacaoproduto[] $variacaoprodutos
 */
class Produto extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'produto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'descricao', 'preco', 'stock', 'id_categoria'], 'default', 'value' => null],
            [['descricao'], 'string'],
            [['preco'], 'number'],
            [['stock', 'id_categoria'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['nome'], 'string', 'max' => 100],
            [['id_categoria'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['id_categoria' => 'id_categoria']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            [['nome', 'descricao', 'preco', 'stock', 'id_categoria'], 'required'], 
            'id_produto' => 'Id Produto',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
            'preco' => 'Preco',
            'stock' => 'Stock',
            'id_categoria' => 'Id Categoria',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        if ($this->getVariacaoprodutos()->exists()) {
            $this->addError('id_produto', 'Este produto possui variações associadas e não pode ser excluído.');
            return false;
        }
    
        // Opcional: evitar apagar produtos já vendidos
        $vendido = \app\models\Itempedido::find()
            ->joinWith('variacaoproduto')
            ->where(['variacaoproduto.id_produto' => $this->id_produto])
            ->exists();
    
        if ($vendido) {
            $this->addError('id_produto', 'Este produto já foi vendido e não pode ser excluído.');
            return false;
        }
    
        return true;
    }
    
    /**
     * Gets query for [[Categoria]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria']);
    }

    /**
     * Gets query for [[Variacaoprodutos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVariacaoprodutos()
    {
        return $this->hasMany(Variacaoproduto::class, ['id_produto' => 'id_produto']);
    }

}
