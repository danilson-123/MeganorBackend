<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "avaliacao".
 *
 * @property int $id_avaliacao
 * @property int|null $id_cliente
 * @property int|null $id_variacao
 * @property string|null $comentario
 * @property int|null $nota
 * @property string|null $data_avaliacao
 *
 * @property Cliente $cliente
 * @property Variacaoproduto $variacao
 */
class Avaliacao extends \yii\db\ActiveRecord
{
    public $uploadFicheiro;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'avaliacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['id_cliente', 'id_variacao', 'comentario', 'nota', 'data_avaliacao'], 'default', 'value' => null],
        [['id_cliente', 'id_variacao', 'nota'], 'integer'],
        [['comentario'], 'string'],
        [['data_avaliacao'], 'safe'],
        [['nota'], 'integer', 'min' => 1, 'max' => 5], // VALIDAÇÃO EXTRA
        [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
        [['id_variacao'], 'exist', 'skipOnError' => true, 'targetClass' => Variacaoproduto::class, 'targetAttribute' => ['id_variacao' => 'id_variacao']],
        [['id_variacao'], 'validateProdutoComprado'], // VALIDAÇÃO DE NEGÓCIO
        [['imagem'], 'string', 'max' => 255],
        [['uploadFicheiro'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, jpeg, png', 'maxSize' => 1024 * 1024 * 2],
    ];
}

/**
 * Validação personalizada: só avaliar produto comprado
 */
public function validateProdutoComprado($attribute, $params)
{
    if ($this->id_cliente && $this->id_variacao) {
        $produtoComprado = \app\models\Itempedido::find()
            ->alias('item')
            ->joinWith('pedido pedido')
            ->where([
                'pedido.id_cliente' => $this->id_cliente,
                'item.id_variacao' => $this->id_variacao,
            ])
            ->exists();

        if (!$produtoComprado) {
            $this->addError($attribute, 'Você só pode avaliar produtos que já comprou.');
        }
    }
}



    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_avaliacao' => 'Id Avaliacao',
            'id_cliente' => 'Id Cliente',
            'id_variacao' => 'Id Variacao',
            'comentario' => 'Comentario',
            'nota' => 'Nota',
            'data_avaliacao' => 'Data Avaliacao',
        ];
    }  

    /**
 * Verifica se pode ser deletado (ex: usado em relatórios)
 */
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Regra fictícia: se nota for 5, avaliação usada em estatísticas, então não apaga
    if ($this->nota === 5) {
        $this->addError('id_avaliacao', 'Esta avaliação é usada em relatórios e não pode ser excluída.');
        return false;
    }

    return true;
}

public function saveWebpImage($upload)
{
    $ext = strtolower($upload->extension);
    $nomeBase = 'avaliacao_' . uniqid();
    $webpDir = Yii::getAlias('@webroot/uploads/avaliacao');

    if (!is_dir($webpDir)) {
        mkdir($webpDir, 0775, true);
    }

    $webpPath = $webpDir . '/' . $nomeBase . '.webp';

    switch ($ext) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($upload->tempName);
            break;
        case 'png':
            $image = imagecreatefrompng($upload->tempName);
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        default:
            return false;
    }

    imagewebp($image, $webpPath, 85);
    imagedestroy($image);

    return 'uploads/avaliacao/' . $nomeBase . '.webp';
}

public static function getNaoVisualizadasPorFuncionario($idFuncionario)
{
    return self::find()
        ->where(['not in', 'id_avaliacao', (new \yii\db\Query())
            ->select('id_avaliacao')
            ->from('avaliacao_visualizada')
            ->where(['id_funcionario' => $idFuncionario])
        ])
        ->count();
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
     * Gets query for [[Variacao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVariacao()
    {
        return $this->hasOne(Variacaoproduto::class, ['id_variacao' => 'id_variacao']);
    }

  /**
 * Retorna o produto associado via variação.
 * 
 * @return \yii\db\ActiveQuery|\app\models\Produto
 */
public function getProduto()
{
    return $this->hasOne(Produto::class, ['id_produto' => 'id_produto'])
                ->via('variacao');
}


}
