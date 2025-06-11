<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "notificacao_visualizada".
 *
 * @property int $id
 * @property int $id_notificacao
 * @property int $id_funcionario
 * @property string $visualizado_em
 */
class NotificacaoVisualizada extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'notificacao_visualizada';
    }

    public function rules()
    {
        return [
            [['id_notificacao', 'id_funcionario'], 'required'],
            [['id_notificacao', 'id_funcionario'], 'integer'],
            [['visualizado_em'], 'safe'],
            [['id_notificacao', 'id_funcionario'], 'unique', 'targetAttribute' => ['id_notificacao', 'id_funcionario']],
        ];
    }

    public function getNotificacao()
    {
        return $this->hasOne(Notificacao::class, ['id_notificacao' => 'id_notificacao']);
    }

    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'id_funcionario']);
    }
}
