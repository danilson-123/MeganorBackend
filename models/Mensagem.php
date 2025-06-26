<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mensagem".
 *
 * @property int $id_mensagem
 * @property int|null $id_cliente
 * @property string|null $assunto
 * @property string|null $conteudo
 * @property string|null $data_envio
 * @property int|null $respondido
 *
 * @property Cliente $cliente
 */
class Mensagem extends \yii\db\ActiveRecord
{ 
    public $uploadFicheiro;


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'mensagem';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'assunto', 'conteudo', 'data_envio'], 'default', 'value' => null],
            [['respondido'], 'default', 'value' => 0],
            [['id_cliente', 'respondido'], 'integer'],
            [['conteudo', 'resposta'], 'string'],
            [['data_envio', 'data_resposta'], 'safe'],
            [['assunto'], 'string', 'max' => 100],
            [['id_cliente'], 'exist', 'skipOnError' => true, 'targetClass' => Cliente::class, 'targetAttribute' => ['id_cliente' => 'id_cliente']],
            [['conteudo'], 'string', 'min' => 10], // Validação extra: mínimo de 10 caracteres
            [['assunto', 'conteudo'], 'required'], // Assunto obrigatório
            [['respondido', 'id_cliente', 'id_funcionario_respondeu'], 'integer'],
            ['uploadFicheiro', 'file', 'extensions' => 'jpg, jpeg, png', 'maxSize' => 1024*1024*2, 'skipOnEmpty' => true],
            [['id_produto'], 'exist', 'skipOnError' => true, 'targetClass' => Produto::class, 'targetAttribute' => ['id_produto' => 'id_produto']],
        ];
    }
    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
    
        // Não permitir exclusão se já tiver sido respondida
        if ($this->respondido) {
            $this->addError('id_mensagem', 'Esta mensagem já foi respondida e não pode ser excluída.');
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
            'id_mensagem' => 'Id Mensagem',
            'id_cliente' => 'Id Cliente',
            'assunto' => 'Assunto',
            'conteudo' => 'Conteudo',
            'data_envio' => 'Data Envio',
            'respondido' => 'Respondido',
            'uploadFicheiro' => 'Imagem (caso necessário)',
            'id_produto' => 'Produto Relacionado',
        ];
    }
    public function saveWebpImage($upload)
    {
        $ext = strtolower($upload->extension);
        $nomeBase = 'mensagem_' . uniqid();
        $webpDir = Yii::getAlias('@webroot/uploads/mensagem');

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

        return 'uploads/mensagem/' . $nomeBase . '.webp';
    }
    public static function getNaoVisualizadasPorFuncionario($idFuncionario)
{
    return self::find()
        ->where(['not in', 'id_mensagem', (new \yii\db\Query())
            ->select('id_mensagem')
            ->from('mensagem_visualizada')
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
 * Nome do cliente (atalho com tratamento de null).
 * @return string|null
 */
public function getNomeCliente()
{
    return $this->cliente->nome ?? null;
}

public function getProduto()
{
    return $this->hasOne(Produto::class, ['id_produto' => 'id_produto']);
}

}
