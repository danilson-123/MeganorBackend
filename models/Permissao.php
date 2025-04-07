<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "permissao".
 *
 * @property int $id_permissao
 * @property int|null $id_funcionario
 * @property string|null $descricao
 *
 * @property Funcionario $funcionario
 */
class Permissao extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'permissao';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_funcionario', 'descricao'], 'default', 'value' => null],
            [['id_funcionario'], 'integer'],
            [['descricao'], 'string', 'max' => 100],
            [['id_funcionario'], 'exist', 'skipOnError' => true, 'targetClass' => Funcionario::class, 'targetAttribute' => ['id_funcionario' => 'id_funcionario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_permissao' => 'Id Permissao',
            'id_funcionario' => 'Id Funcionario',
            'descricao' => 'Descricao',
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
