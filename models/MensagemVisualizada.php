<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "mensagem_visualizada".
 *
 * @property int $id_mensagem
 * @property int $id_funcionario
 * @property string|null $data_visualizacao
 *
 * @property Mensagem $mensagem
 * @property Funcionario $funcionario
 */
class MensagemVisualizada extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'mensagem_visualizada';
    }

    public function rules()
    {
        return [
            [['id_mensagem', 'id_funcionario'], 'required'],
            [['id_mensagem', 'id_funcionario'], 'integer'],
            [['data_visualizacao'], 'safe'],
            [['id_mensagem', 'id_funcionario'], 'unique', 'targetAttribute' => ['id_mensagem', 'id_funcionario']],
            [['id_mensagem'], 'exist', 'skipOnError' => true, 'targetClass' => Mensagem::class, 'targetAttribute' => ['id_mensagem' => 'id_mensagem']],
            [['id_funcionario'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['id_funcionario' => 'id_funcionario']],
        ];
    }

    public function getMensagem()
    {
        return $this->hasOne(Mensagem::class, ['id_mensagem' => 'id_mensagem']);
    }

    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'id_funcionario']);
    }
}
