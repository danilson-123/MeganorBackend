<?php

namespace app\models;

use Yii;

/**
 * Modelo para a tabela "avaliacao_visualizada".
 */
class AvaliacaoVisualizada extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'avaliacao_visualizada';
    }

    public function rules()
    {
        return [
            [['id_avaliacao', 'id_funcionario'], 'required'],
            [['id_avaliacao', 'id_funcionario'], 'integer'],
            [['data_visualizacao'], 'safe'],
            [['id_avaliacao', 'id_funcionario'], 'unique', 'targetAttribute' => ['id_avaliacao', 'id_funcionario']],
            [['id_avaliacao'], 'exist', 'skipOnError' => true, 'targetClass' => Avaliacao::class, 'targetAttribute' => ['id_avaliacao' => 'id_avaliacao']],
            [['id_funcionario'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['id_funcionario' => 'id_funcionario']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_avaliacao' => 'Avaliação',
            'id_funcionario' => 'Funcionário',
            'data_visualizacao' => 'Data de Visualização',
        ];
    }

    public function getAvaliacao()
    {
        return $this->hasOne(Avaliacao::class, ['id_avaliacao' => 'id_avaliacao']);
    }

    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'id_funcionario']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord && empty($this->data_visualizacao)) {
                $this->data_visualizacao = date('Y-m-d H:i:s');
            }
            return true;
        }
        return false;
    }
}
