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
 * @property string|null $marca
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
        [['id_produto'], 'integer'],
        [['ativo'], 'boolean'], 
        [['cor'], 'string', 'max' => 50],
        [['manual_instrucao', 'video_instalacao'], 'string', 'max' => 255],
        [['video_instalacao'], 'url'],
        [['manual_instrucao'], 'file', 'extensions' => 'pdf', 'maxSize' => 1024 * 1024 * 5, 'skipOnEmpty' => true], // 5MB máx.
        [['id_produto', 'cor'], 'unique', 'targetAttribute' => ['id_produto', 'cor'], 'message' => 'Essa variação já existe para esse produto.'],
    ];
}
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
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
            'id_variacao' => 'Id Variação',
            'id_produto' => 'Id Produto',
            'cor' => 'Cor',
            'manual_instrucao' => 'Manual de Instrução (PDF)',
            'video_instalacao' => 'Vídeo de Instalação (Vimeo)',
            'ativo' => 'Ativo',
        ];
    }

    public static function findAtivos()
{
    return self::find()->where(['ativo' => true]);
}


    /**
     * Gets query for [[Avaliacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
public function getAvaliacaos()
{
    return $this->hasMany(Avaliacao::class, ['id_variacao' => 'id_variacao'])
        ->andWhere(['id_cliente' => Yii::$app->user->identity->getRealId()]);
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
