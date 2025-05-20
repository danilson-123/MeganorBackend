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

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $user = Yii::$app->user->identity;
        $descricaoLower = strtolower($this->descricao);

        if ($user) {
            // Definir entidade com base na descrição
            if (preg_match('/login|logout|erro|falha de autenticação/', $descricaoLower)) {
                $this->entidade = 'Logs do Sistema';
            } elseif (preg_match('/produto|instalação|indispon[ií]vel|dispon[ií]vel/', $descricaoLower)) {
                $this->entidade = 'Logs de Logística';
            } elseif (preg_match('/mensagem|avaliação|carrinho/', $descricaoLower)) {
                $this->entidade = 'Logs de Cliente';
            } elseif (in_array($user->perfil, ['gerente', 'secretario'])) {
                $this->entidade = 'administrativa';
            }

            // Somente para perfis internos (gerente/secretario), salva id_funcionario
            if (in_array($user->perfil, ['gerente', 'secretario'])) {
                $this->id_funcionario = $user->id;
            } else {
                $this->id_funcionario = null; // Remove referência para clientes
            }

            // Se cliente, ajusta a descrição para incluir nome
            if ($user->perfil === 'cliente' && stripos($this->descricao, 'Usuário:') !== false) {
                // Extrai nome de e-mail ou username
                $nomeCliente = explode('@', $user->username)[0] ?? 'desconhecido';
                $this->descricao = preg_replace(
                    '/Usuário:\s*[^)]+/',
                    'Usuário: cliente - ' . $nomeCliente,
                    $this->descricao
                );
            }
        }

        return true;
    }

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        // Exemplo: impedir remoção de logs críticos
        if (
            preg_match('/dispon[ií]vel/i', $this->descricao) ||
            preg_match('/estado/i', $this->descricao)
        ) {
            $this->addError('id_log', 'Este log está relacionado a ações críticas (como alteração de disponibilidade ou estado) e não pode ser excluído.');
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

    /**
     * Nome do funcionário responsável (atalho).
     * @return string|null
     */
    public function getNomeFuncionario()
    {
        return $this->funcionario->nome ?? null;
    }
}
