<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "funcionario".
 *
 * @property int $id_funcionario
 * @property string|null $nome
 * @property string|null $email
 * @property string|null $senha
 * @property string|null $perfil
 * @property int|null $ativo
 *
 * @property Logalteracoes[] $logalteracoes
 * @property Notificacao[] $notificacaos
 * @property Permissao[] $permissaos
 */
class Funcionario extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const PERFIL_SECRETARIO = 'secretario';
    const PERFIL_GERENTE = 'gerente';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'funcionario';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'email', 'senha', 'perfil'], 'required'],
            [['nome', 'email', 'senha', 'perfil'], 'default', 'value' => null],
            [['ativo'], 'default', 'value' => 1],
            [['perfil'], 'string'],
            [['ativo'], 'integer'],
            [['nome', 'email'], 'string', 'max' => 100],
            [['senha'], 'string', 'max' => 255],
            ['perfil', 'in', 'range' => array_keys(self::optsPerfil())],
            [['email'], 'unique'],
            [['senha'], 'string', 'max' => 255],
            [['senha'], 'match', 'pattern' => '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{12,}$/',
                'message' => 'A palavra-passe deve ter pelo menos 12 caracteres, incluindo maiúsculas, minúsculas, números e símbolos.'
            ],
            ['perfil', 'validatePerfilFuncao'], // validação de regra de negócio
        ];
    }

    /**
 * Validação personalizada: um gerente só pode ser criado pelo próprio gerente
 */
public function validatePerfilFuncao($attribute, $params)
{
    if (
        $this->perfil === self::PERFIL_GERENTE &&
        Yii::$app->user->identity->perfil !== self::PERFIL_GERENTE
    ) {
        $this->addError($attribute, 'Apenas um gerente pode criar outro gerente.');
    }
}

public function setPassword($password)
{
    $this->senha = Yii::$app->security->generatePasswordHash($password);
}

public function validatePassword($password)
{
    return Yii::$app->security->validatePassword($password, $this->senha);
}


public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if ($this->getLogalteracoes()->exists()) {
        $this->addError('id_funcionario', 'Este funcionário possui logs de alterações e não pode ser deletado.');
        return false;
    }

    if ($this->getNotificacaos()->exists()) {
        $this->addError('id_funcionario', 'Este funcionário tem notificações associadas e não pode ser deletado.');
        return false;
    }

    if ($this->getLogalteracoes()->exists()) {
    throw new \yii\web\ServerErrorHttpException('Funcionário possui logs e não pode ser excluído.');
}


    return true;
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_funcionario' => 'Id Funcionario',
            'nome' => 'Nome',
            'email' => 'Email',
            'senha' => 'Senha',
            'perfil' => 'Perfil',
            'ativo' => 'Ativo',
        ];
    }

    /**
     * Gets query for [[Logalteracoes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLogalteracoes()
    {
        return $this->hasMany(Logalteracoes::class, ['id_funcionario' => 'id_funcionario']);
    }

    /**
     * Gets query for [[Notificacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacaos()
    {
        return $this->hasMany(Notificacao::class, ['id_funcionario' => 'id_funcionario']);
    }

    /**
     * Gets query for [[Permissaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPermissaos()
    {
        return $this->hasMany(Permissao::class, ['id_funcionario' => 'id_funcionario']);
    }


    /**
     * column perfil ENUM value labels
     * @return string[]
     */
    public static function optsPerfil()
    {
        return [
            self::PERFIL_SECRETARIO => 'secretario',
            self::PERFIL_GERENTE => 'gerente',
        ];
    }

    /**
     * @return string
     */
    public function displayPerfil()
    {
        return self::optsPerfil()[$this->perfil];
    }

    /**
     * @return bool
     */
    public function isPerfilSecretario()
    {
        return $this->perfil === self::PERFIL_SECRETARIO;
    }

    public function setPerfilToSecretario()
    {
        $this->perfil = self::PERFIL_SECRETARIO;
    }

    /**
     * @return bool
     */
    public function isPerfilGerente()
    {
        return $this->perfil === self::PERFIL_GERENTE;
    }

    public function setPerfilToGerente()
    {
        $this->perfil = self::PERFIL_GERENTE;
    }   

 public function temPermissao($tipo)
{
    return in_array($tipo, array_column($this->permissaos, 'descricao'));
}


}
