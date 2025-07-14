<?php

namespace app\models;

use Yii;

class Variacaoproduto extends \yii\db\ActiveRecord
{
    public $video_tipo;    
    public $videoFile;    

    public static function tableName()
    {
        return 'variacaoproduto';
    }

    public function rules()
    {
        return [
            [['id_produto'], 'integer'],
            [['ativo'], 'boolean'],
            [['cor'], 'string', 'max' => 50],
            [['manual_instrucao', 'video_instalacao'], 'string', 'max' => 255],

            [['video_tipo'], 'in', 'range' => ['vimeo', 'upload']],
            [['video_tipo'], 'required'],

            [['video_instalacao'], 'url',
                'when' => fn($model) => $model->video_tipo === 'vimeo',
                'whenClient' => "function(attr, value) {
                    return $('input[name=\"Variacaoproduto[video_tipo]\"]:checked').val() === 'vimeo';
                }"
            ],

            [['videoFile'], 'file', 
                'extensions' => 'mp4,avi,mov,mkv',
                'maxSize' => 1024 * 1024 * 50,  // 50MB
                'skipOnEmpty' => true,
                'when' => fn($model) => $model->video_tipo === 'upload',
                'whenClient' => "function(attr, value) {
                    return $('input[name=\"Variacaoproduto[video_tipo]\"]:checked').val() === 'upload';
                }"
            ],

            [['manual_instrucao'], 'file', 
                'extensions' => 'pdf',
                'maxSize' => 1024 * 1024 * 500,
                'skipOnEmpty' => true
            ],

            [['id_produto', 'cor'], 'unique', 
                'targetAttribute' => ['id_produto', 'cor'], 
                'message' => 'Essa variação já existe para esse produto.'
            ],
        ];
    }

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        if ($this->getItemcarrinhos()->exists()) {
            $this->addError('id_variacao', 'Esta variação está em carrinhos de clientes e não pode ser excluída.');
            return false;
        }

        return true;
    }

    public function attributeLabels()
    {
        return [
            'id_variacao' => 'Id Variação',
            'id_produto' => 'Id Produto',
            'cor' => 'Cor',
            'manual_instrucao' => 'Manual de Instrução (PDF)',
            'video_instalacao' => 'Link do Vimeo',
            'video_tipo' => 'Tipo de Vídeo',
            'videoFile' => 'Arquivo de Vídeo (MP4)',
            'ativo' => 'Ativo',
        ];
    }

    public static function findAtivos()
    {
        return self::find()->where(['ativo' => true]);
    }

    public function getAvaliacaos()
    {
        return $this->hasMany(Avaliacao::class, ['id_variacao' => 'id_variacao'])
            ->andWhere(['id_cliente' => Yii::$app->user->identity->getRealId()]);
    }

    public function getItemcarrinhos()
    {
        return $this->hasMany(Itemcarrinho::class, ['id_variacao' => 'id_variacao']);
    }

    public function getItempedidos()
    {
        return $this->hasMany(Itempedido::class, ['id_variacao' => 'id_variacao']);
    }

    public function getProduto()
    {
        return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
    }

    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id_categoria' => 'id_categoria'])
            ->via('produto');
    }

    /**
     * Função auxiliar para salvar vídeo upload manual.
     */
    public function saveUploadedVideo()
{
    if ($this->video_tipo === 'upload' && $this->videoFile instanceof \yii\web\UploadedFile) {
        $dir = Yii::getAlias('@webroot/uploads/variacao');
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $fileName = 'variacao_' . uniqid() . '.' . $this->videoFile->extension;
        $filePath = $dir . '/' . $fileName;

        if ($this->videoFile->saveAs($filePath)) {
            $this->video_instalacao = 'uploads/variacao/' . $fileName;
            return true;
        }
        return false;
    }
    return true;
}

}
