<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "marca".
 *
 * @property int $id_marca
 * @property string $nome
 * @property string|null $imagem
 * @property int $total_produtos
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Produto[] $produtos
 */
class Marca extends ActiveRecord
{
    public static function tableName()
    {
        return 'marca';
    }

    public function rules()
    {
        return [
            [['nome'], 'required'],
            [['nome'], 'unique'],
            [['total_produtos'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['nome'], 'string', 'max' => 100],
            [['imagem'], 'string', 'max' => 255],
            [['imagem'], 'required', 'on' => ['create', 'update']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_marca' => 'ID',
            'nome' => 'Nome',
            'imagem' => 'Imagem',
            'total_produtos' => 'Total de Produtos',
            'created_at' => 'Criado em',
            'updated_at' => 'Atualizado em',
        ];
    }

    /**
     * Relação com Produto
     */
  public function getProdutos()
{
    return $this->hasMany(\app\models\Produto::class, ['marca' => 'nome']);
}


    /**
     * Converte imagem para WEBP (igual Produto)
     */
    public function saveWebpImage($upload)
    {
        $ext = strtolower($upload->extension);
        $nomeBase = 'marca_' . uniqid();
        $webpDir = Yii::getAlias('@webroot/uploads/marcas');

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
                return false; // extensão não suportada
        }

        imagewebp($image, $webpPath, 85);
        imagedestroy($image);

        return 'uploads/marcas/' . $nomeBase . '.webp';
    }
}
