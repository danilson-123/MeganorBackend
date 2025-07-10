<?php

namespace app\models;
use app\components\Auditoria;
use Yii;

/**
 * This is the model class for table "cliente".
 *
 * @property int $id_cliente
 * @property string|null $nome
 * @property string|null $email
 * @property string|null $senha
 * @property string|null $telefone
 * @property string|null $data_registo
 * @property int|null $ativo
 * @property string|null $ultimo_acesso
 *
 * @property Avaliacao[] $avaliacaos
 * @property Carrinho[] $carrinhos
 * @property Endereco[] $enderecos
 * @property Mensagem[] $mensagems
 * @property Notificacao[] $notificacaos
 * @property Pedido[] $pedidos
 */
class Cliente extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cliente';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome', 'email', 'senha', 'telefone', 'data_registo', 'ultimo_acesso'], 'default', 'value' => null],
            [['ativo'], 'default', 'value' => 1],
            [['data_registo', 'ultimo_acesso'], 'safe'],
            [['ativo'], 'integer'],
            [['nome', 'email'], 'string', 'max' => 100],
            [['senha'], 'string', 'max' => 255],
            [['telefone'], 'string', 'max' => 20],
            [['email'], 'unique'],
            [['email'], 'email'],
            [['telefone'], 'match', 'pattern' => '/^\+?[0-9]{9,15}$/', 'message' => 'Formato de telefone inválido.'],
            [['nome', 'email', 'senha'], 'required'], // campos essenciais
            [['perfil'], 'in', 'range' => ['cliente', 'cliente_profissional']],
            [['solicita_perfil_profissional'], 'boolean'],
            [['desconto_percentual'], 'number', 'min' => 0, 'max' => 100],
            [['nif'], 'string', 'max' => 20],
            [['nif'], 'match', 'pattern' => '/^[0-9]{9,}$/', 'message' => 'NIF inválido. Deve conter pelo menos 9 dígitos.'],
            [['nif'], 'required', 'when' => function ($model) {
             return $model->solicita_perfil_profissional;
            }, 'whenClient' => "function(attribute, value) {
           return $('#profissional').is(':checked');
          }"],
          [['perfil', 'token_redefinir_senha', 'expira_em', 'solicita_perfil_profissional', 'desconto_percentual', 'nif'], 'safe'],
          [['nome', 'email', 'senha'], 'required', 'on' => 'create'],
         [['nome', 'email'], 'required', 'on' => 'update'],
         [['telefone'], 'safe'],



        ];
    }

    public function beforeDelete()
{
    if (!parent::beforeDelete()) {
        return false;
    }

    if (
        $this->getPedidos()->exists() ||
        $this->getAvaliacaos()->exists() ||
        $this->getCarrinhos()->exists()
    ) {
        $this->addError('id_cliente', 'Este cliente possui dados associados e não pode ser removido.');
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
            'id_cliente' => 'Id Cliente',
            'nome' => 'Nome',
            'email' => 'Email',
            'senha' => 'Senha',
            'telefone' => 'Telefone',
            'data_registo' => 'Data Registo',
            'ativo' => 'Ativo',
            'ultimo_acesso' => 'Ultimo Acesso',
            'nif' => 'NIF',
        ];
    }  

    public function setPassword($password)
{
    $this->senha = Yii::$app->security->generatePasswordHash($password);
}

public function validatePassword($password)
{
    return Yii::$app->security->validatePassword($password, $this->senha);
}


public function gerarTokenRedefinicao()
{
    $this->token_redefinir_senha = Yii::$app->security->generateRandomString() . '_' . time();
    $this->expira_em = time() + 3600;
}

public static function findByPasswordResetToken($token)
{
    return static::find()
        ->where(['token_redefinir_senha' => $token])
        ->andWhere(['>', 'expira_em', time()])
        ->one();
}

public function removePasswordResetToken()
{
    $this->token_redefinir_senha = null;
    $this->expira_em = null;
}

public static function getNaoVisualizadosPorFuncionario($idFuncionario)
{
    return self::find()
        ->where(['not in', 'id_cliente', (new \yii\db\Query())
            ->select('cliente_id')
            ->from('cliente_visualizado')
            ->where(['funcionario_id' => $idFuncionario])
        ])
        ->count();
}

public function fields()
{
    return [
        'id_cliente',
        'nome',
        'email',
        'nif',
        'perfil',
        'desconto_percentual' => function ($model) {
            return (float) ($model->desconto_percentual ?? 0);
        },
        'solicita_perfil_profissional' => function ($model) {
            return (bool) $model->solicita_perfil_profissional;
        },
    ];
}

public function scenarios()
{
    $scenarios = parent::scenarios();
    $scenarios['create'] = ['nome', 'email', 'senha', 'telefone', 'nif'];
    $scenarios['update'] = ['nome', 'email', 'telefone', 'nif'];
    return $scenarios;
}


    /**
     * Gets query for [[Avaliacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAvaliacaos()
    {
        return $this->hasMany(Avaliacao::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Carrinhos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCarrinhos()
    {
        return $this->hasMany(Carrinho::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Enderecos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEnderecos()
    {
        return $this->hasMany(Endereco::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Mensagems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMensagems()
    {
        return $this->hasMany(Mensagem::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Notificacaos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotificacaos()
    {
        return $this->hasMany(Notificacao::class, ['id_cliente' => 'id_cliente']);
    }

    /**
     * Gets query for [[Pedidos]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPedidos()
    {
        return $this->hasMany(Pedido::class, ['id_cliente' => 'id_cliente']);
    }  

public function getEnderecoPrincipal()
{
    $end = $this->enderecos[0] ?? null;
    return $end ? "{$end->rua}, {$end->cidade}" : 'Sem endereço';
}


}
