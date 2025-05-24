<?php

namespace app\models;
use yii\db\ActiveRecord;
use Yii;

/**
 * This is the model class for table "permissao".
 *
 * @property int $id_permissao
 * @property int|null $id_funcionario
 * @property string|null $descricao
 *  @property string|null $created_at
 * @property Funcionario $funcionario
 */
class Permissao extends \yii\db\ActiveRecord
{
 const FUNCIONARIO_CRIAR = 'funcionarioCriar';
 const FUNCIONARIO_ATUALIZAR = 'funcionarioAtualizar';
 const METODOENVIO_CRIAR = 'metodoenvioCriar';
 const METODOENVIO_ATUALIZAR = 'metodoenvioAtualizar';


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
            [['descricao'], 'validatePermissaoUnica'],
        ];
    }

      public static function getTiposDisponiveis()
    {
        return [
            self::FUNCIONARIO_CRIAR => 'Criar Funcionário',
            self::FUNCIONARIO_ATUALIZAR => 'Atualizar Funcionário',
            self::METODOENVIO_CRIAR => 'Criar Método de Envio',
            self::METODOENVIO_ATUALIZAR => 'Atualizar Método de Envio',
        ];
    }
/**
 * Validação personalizada: funcionário não pode ter permissões duplicadas
 */
public function validatePermissaoUnica($attribute, $params)
{
    if (!$this->hasErrors()) {
        $query = self::find()->where(['id_funcionario' => $this->id_funcionario, 'descricao' => $this->descricao]);

        // Se for edição, ignora a própria permissão
        if (!$this->isNewRecord) {
            $query->andWhere(['<>', 'id_permissao', $this->id_permissao]);
        }

        if ($query->exists()) {
            $this->addError($attribute, 'Este funcionário já possui esta permissão.');
        }
    }
}

public function beforeSave($insert)
{
    if (parent::beforeSave($insert)) {
        if ($insert) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return true;
    }
    return false;
}

public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    // Verificação fictícia: se houver logs com esta permissão, não apagar
    $usada = \app\models\Logalteracoes::find()
        ->where(['entidade_afetada' => 'permissao', 'id_entidade' => $this->id_permissao])
        ->exists();

    if ($usada) {
        $this->addError('id_permissao', 'Esta permissão está referenciada em logs e não pode ser excluída.');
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

    /**
     * Retorna o nome do funcionário ou '---'
     *
     * @return string
     */
    public function getNomeFuncionario()
    {
        return $this->funcionario->nome ?? '---';
    }

}
