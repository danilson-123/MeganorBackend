<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "variacaoproduto".
 *
 * @property int $id_variacao
 * @property int|null $id_produto
 * @property string|null $cor
 * @property string|null $tamanho
 * @property string|null $motor
 *
 * @property Avaliacao[] $avaliacaos
 * @property Itemcarrinho[] $itemcarrinhos
 * @property Itempedido[] $itempedidos
 * @property Produto $produto
 */
class Variacaoproduto extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'variacaoproduto';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_produto', 'cor', 'tamanho', 'motor'], 'default', 'value' => null],
            [['id_produto'], 'integer'],
            [['cor', 'tamanho'], 'string', 'max' => 50],
            [['motor'], 'string', 'max' => 100],
            [['id_produto'], 'exist', 'skipOnError' => true, 'targetClass' => Produto::class, 'targetAttribute' => ['id_produto' => 'id_produto']],
            [['id_produto', 'cor', 'tamanho', 'motor'], 'unique', 'targetAttribute' => ['id_produto', 'cor', 'tamanho', 'motor'], 'message' => 'Essa combinação de variação já existe.'],
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        // Checa se está relacionada a item de pedido
        if ($this->getItempedidos()->exists()) {
            $this->addError('id_variacao', 'Esta variação já foi vendida e não pode ser excluída.');
            return false;
        }
    
        // Checa se está em carrinhos ativos
        if ($this->getItemcarrinhos()->exists()) {
            $this->addError('id_variacao', 'Esta variação está em carrinhos de clientes e não pode ser excluída.');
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
            'id_variacao' => 'Id Variacao',
            'id_produto' => 'Id Produto',
            'cor' => 'Cor',
            'tamanho' => 'Tamanho',
            'motor' => 'Motor',
        ];
    }

    /**
     * Gets query for [[Avaliacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvaliacaos()
    {
        return $this->hasMany(Avaliacao::class, ['id_variacao' => 'id_variacao']);
    }

    /**
     * Gets query for [[Itemcarrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItemcarrinhos()
    {
        return $this->hasMany(Itemcarrinho::class, ['id_variacao' => 'id_variacao']);
    }

    /**
     * Gets query for [[Itempedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getItempedidos()
    {
        return $this->hasMany(Itempedido::class, ['id_variacao' => 'id_variacao']);
    }

    /**
     * Gets query for [[Produto]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProduto()
    {
        return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
    }

    /**
 * Retorna a categoria a que o produto pertence.
 * 
 * @return \yii\db\ActiveQuery|\app\models\Categoria
 */
public function getCategoria()
{
    return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria'])
        ->via('produto');
}



}
