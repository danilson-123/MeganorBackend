<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "instalacao".
 *
 * @property int $id_instalacao
 * @property int|null $id_pedido
 * @property string|null $data_agendada
 * @property string|null $status
 * @property int|null $concluida
 *
 * @property Pedido $pedido
 */
class Instalacao extends \yii\db\ActiveRecord
{

    public $uploadFicheiro;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'instalacao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
    [['id_pedido', 'data_agendada', 'status'], 'required'], // ← Torna esses campos obrigatórios
    [['id_pedido', 'data_agendada', 'status'], 'default', 'value' => null],
    [['concluida'], 'default', 'value' => 0],
    [['id_pedido', 'concluida'], 'integer'],
    [['data_agendada'], 'safe'],
    [['status'], 'string', 'max' => 50],
    [['id_pedido'], 'exist', 'skipOnError' => true, 'targetClass' => Pedido::class, 'targetAttribute' => ['id_pedido' => 'id_pedido']],
    [['id_pedido'], 'validateInstalacaoDuplicada'],
    [['imagem'], 'string', 'max' => 255],
    [['uploadFicheiro'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, jpeg, png', 'maxSize' => 1024 * 1024 * 2],
];

    }

    public function saveWebpImage($upload)
{
    $ext = strtolower($upload->extension);
    $nomeBase = 'instalacao_' . uniqid();
    $webpDir = Yii::getAlias('@webroot/uploads/instalacao');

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

    return 'uploads/instalacao/' . $nomeBase . '.webp';
}

/**
 * Regra de negócio: um pedido só pode ter **uma** instalação associada
 */
public function validateInstalacaoDuplicada($attribute, $params)
{
    if (!$this->isNewRecord) {
        return;
    }

    if (self::find()->where(['id_pedido' => $this->id_pedido])->exists()) {
        $this->addError($attribute, 'Este pedido já possui uma instalação associada.');
    }
}
public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);

    if (isset($changedAttributes['status'])) {
        if (in_array($this->status, ['agendada', 'concluida'])) {
            try {
                Yii::$app->runAction('email/notificar-instalacao', ['idPedido' => $this->id_pedido]);
            } catch (\Throwable $e) {
                Yii::error("Erro ao enviar notificação de instalação: " . $e->getMessage());
            }
        }
    }
}
public function beforeSave($insert)
{
    if (!parent::beforeSave($insert)) {
        return false;
    }

    // Bloqueia qualquer edição se o registro atual já está como concluído
    if (!$insert && strtolower($this->getOldAttribute('status')) === 'concluida') {
        $this->addError('status', 'Instalações concluídas não podem ser modificadas.');
        return false;
    }

    // Atualiza flag "concluida"
    $this->concluida = strtolower($this->status) === 'concluida' ? 1 : 0;

    return true;
}


public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if ($this->concluida) {
        $this->addError('id_instalacao', 'Instalações concluídas não podem ser excluídas.');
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
            'id_instalacao' => 'Id Instalacao',
            'id_pedido' => 'Id Pedido',
            'data_agendada' => 'Data Agendada',
            'status' => 'Status',
            'concluida' => 'Concluida',
        ];
    }

    /**
     * Gets query for [[Pedido]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedido()
    {
        return $this->hasOne(Pedido::class, ['id_pedido' => 'id_pedido']);
    }

}
