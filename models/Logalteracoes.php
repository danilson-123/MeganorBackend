<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "logalteracoes".
 *
 * @property int $id_log
 * @property string|null $entidade
 * @property string|null $descricao
 * @property string|null $data
 * @property int|null $id_funcionario
 *
 * @property Funcionario $funcionario
 */
class Logalteracoes extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'logalteracoes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['entidade', 'descricao', 'data', 'id_funcionario'], 'default', 'value' => null],
            [['descricao'], 'string'],
            [['data'], 'safe'],
            [['id_funcionario'], 'integer'],
            [['entidade'], 'string', 'max' => 50],
            [['id_funcionario'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['id_funcionario' => 'id_funcionario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_log' => 'Id Log',
            'entidade' => 'Entidade',
            'descricao' => 'Descricao',
            'data' => 'Data',
            'id_funcionario' => 'Id Funcionario',
        ];
    }

    /**
     * Gets query for [[Funcionario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFuncionario()
    {
        return $this->hasOne(Funcionario::class, ['id_funcionario' => 'id_funcionario']);
    }

}
