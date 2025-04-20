<?php

namespace app\models;
use app\components\Auditoria;

use Yii;

/**
 * This is the model class for table "categoria".
 *
 * @property int $id_categoria
 * @property string|null $nome
 * @property string|null $descricao
 *
 * @property Produto[] $produtos
 */
class Categoria extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categoria';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'descricao'], 'default', 'value' => null],
            [['descricao'], 'string'],
            [['nome'], 'string', 'max' => 100],
            [['nome'], 'required'],
            [['nome'], 'validateNomeUnico'],
        ];
    }

    /**
 * Impede nomes duplicados (case-insensitive)
 */
public function validateNomeUnico($attribute, $params)
{
    $query = self::find()->where(['like', 'nome', $this->$attribute]);

    if (!$this->isNewRecord) {
        $query->andWhere(['<>', 'id_categoria', $this->id_categoria]);
    }

    if ($query->exists()) {
        $this->addError($attribute, 'Já existe uma categoria com esse nome.');
    }
}


/**
 * Impede remoção se houver produtos vinculados
 */
public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if ($this->getProdutos()->exists()) {
        $this->addError('id_categoria', 'Não é possível remover esta categoria pois ela possui produtos associados.');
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
            'id_categoria' => 'Id Categoria',
            'nome' => 'Nome',
            'descricao' => 'Descricao',
        ];
    }

    /**
     * Gets query for [[Produtos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProdutos()
    {
        return $this->hasMany(Produto::class, ['id_categoria' => 'id_categoria']);
    }

}
