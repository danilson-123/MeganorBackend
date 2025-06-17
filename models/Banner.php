<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "banner".
 *
 * @property int $id
 * @property string $titulo
 * @property string|null $descricao
 * @property string $imagem
 * @property string|null $link_destino
 * @property int|null $ordem
 * @property bool $ativo
 * @property string $criado_em
 * @property string $atualizado_em
 */
class Banner extends \yii\db\ActiveRecord
{
    public $uploadFicheiro;

    public static function tableName()
    {
        return 'banner';
    }

    public function rules()
    {
        return [
            [['titulo', 'imagem'], 'required'],
            [['descricao'], 'string'],
            [['ordem'], 'integer'],
            [['ativo'], 'boolean'],
            [['criado_em', 'atualizado_em'], 'safe'],
            [['titulo', 'imagem', 'link_destino'], 'string', 'max' => 255],

            [['uploadFicheiro'], 'file', 'skipOnEmpty' => false, 'extensions' => 'jpg, jpeg, png', 'maxSize' => 1024 * 1024 * 2,
                'when' => function ($model) {
                    return $model->isNewRecord;
                },
                'whenClient' => "function (attribute, value) {
                    return $('#banner-id').val() === '';
                }",
                'message' => 'Por favor, envie uma imagem para o banner.',
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'titulo' => 'Título',
            'descricao' => 'Descrição',
            'imagem' => 'Imagem',
            'link_destino' => 'Link de Destino',
            'ordem' => 'Ordem',
            'ativo' => 'Ativo',
            'criado_em' => 'Criado em',
            'atualizado_em' => 'Atualizado em',
        ];
    }

    public function uploadImagem()
    {
        $upload = $this->uploadFicheiro;
        if (!$upload) {
            return false;
        }

        $ext = strtolower($upload->extension);
        $nomeBase = 'banner_' . uniqid();
        $webpDir = Yii::getAlias('@webroot/uploads/banner');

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

        $this->imagem = 'uploads/banner/' . $nomeBase . '.webp';
        return true;
    }

   public function fields()
{
    return [
        'titulo',
        'descricao',
        'link_destino',
        'imagem_url' => function ($model) {
            return Yii::$app->request->hostInfo . '/' . ltrim($model->imagem, '/');
        },
    ];
}


    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            $now = date('Y-m-d H:i:s');
            if ($insert) {
                $this->criado_em = $now;
            }
            $this->atualizado_em = $now;
            return true;
        }
        return false;
    }
}