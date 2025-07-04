<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

class User extends BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $email;
    public $senha;
    public $password_hash;
    public $perfil;

    public static function findIdentity($id)
    {
        if (!str_contains($id, '_')) {
            return null;
        }

        [$tipo, $realId] = explode('_', $id, 2);

        if ($tipo === 'cliente') {
            $cliente = Cliente::findOne(['id_cliente' => $realId, 'ativo' => 1]);
            if ($cliente) {
                return new static([
                    'id' => $cliente->id_cliente,
                    'username' => $cliente->email,
                    'senha' => $cliente->senha,
                    'perfil' => $cliente->perfil,
                ]);
            }
        }

        if (in_array($tipo, ['secretario', 'gerente'])) {
            $func = Funcionario::findOne(['id_funcionario' => $realId, 'ativo' => 1]);
            if ($func) {
                return new static([
                    'id' => $func->id_funcionario,
                    'username' => $func->email,
                    'senha' => $func->senha,
                    'perfil' => $func->perfil,
                ]);
            }
        }

        return null;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        try {
            /** @var \app\components\JwtService $jwt */
            $jwt = Yii::$app->jwt;
            $parsedToken = $jwt->parseToken($token);

            if (!$jwt->validateToken($token)) {
                return null;
            }

            $claims = $parsedToken->claims();
            $userId = $claims->get('uid');
            $perfil = $claims->get('perfil');

            if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
                return null;
            }

            $cliente = Cliente::findOne(['id_cliente' => $userId, 'ativo' => 1]);
            if ($cliente) {
                return new static([
                    'id' => $cliente->id_cliente,
                    'email' => $cliente->email,
                    'senha' => $cliente->senha,
                    'perfil' => $cliente->perfil,
                ]);
            }

        } catch (\Throwable $e) {
            Yii::error("Erro no JWT: " . $e->getMessage(), __METHOD__);
            return null;
        }

        return null;
    }

    public static function findByUsername($username)
    {
        $func = Funcionario::findOne(['email' => $username, 'ativo' => 1]);
        if ($func) {
            return new static([
                'id' => $func->id_funcionario,
                'username' => $func->email,
                'senha' => $func->senha,
                'perfil' => $func->perfil,
            ]);
        }

        $cliente = Cliente::findOne(['email' => $username, 'ativo' => 1]);
        if ($cliente) {
            return new static([
                'id' => $cliente->id_cliente,
                'username' => $cliente->email,
                'senha' => $cliente->senha,
                'perfil' => $cliente->perfil,
            ]);
        }

        return null;
    }

    public static function findByEmail($email)
    {
        return self::findByUsername($email);
    }

    public function getId()
    {
        $tipo = in_array($this->perfil, ['cliente', 'cliente_profissional']) ? 'cliente' : $this->perfil;
        return $tipo . '_' . $this->id;
    }

    public function getRealId()
    {
        if (str_contains($this->id, '_')) {
            return (int) explode('_', $this->id)[1];
        }
        return (int) $this->id;
    }

    public function getIdCliente()
    {
        return in_array($this->perfil, ['cliente', 'cliente_profissional'])
            ? $this->getRealId()
            : null;
    }

    public function getIdFuncionario()
    {
        return in_array($this->perfil, ['secretario', 'gerente'])
            ? $this->getRealId()
            : null;
    }

    public function getAuthKey()
    {
        return null;
    }

    public function validateAuthKey($authKey)
    {
        return true;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->senha);
    }

    public function getNome()
    {
        if (in_array($this->perfil, ['cliente', 'cliente_profissional'])) {
            $cliente = Cliente::findOne(['id_cliente' => $this->getRealId()]);
            return $cliente->nome ?? 'Cliente';
        }

        if (in_array($this->perfil, ['secretario', 'gerente'])) {
            $func = Funcionario::findOne(['id_funcionario' => $this->getRealId()]);
            return $func->nome ?? ucfirst($this->perfil);
        }

        return 'Usuário';
    }
}
