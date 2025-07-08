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
    public $perfil;

    public static function findIdentity($id)
    {
        if (!str_contains($id, '_')) {
            return null;
        }

        [$tipo, $realId] = explode('_', $id, 2);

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

            if (in_array($perfil, ['secretario', 'gerente'])) {
                $func = Funcionario::findOne(['id_funcionario' => $userId, 'ativo' => 1]);
                if ($func) {
                    return new static([
                        'id' => $func->id_funcionario,
                        'email' => $func->email,
                        'senha' => $func->senha,
                        'perfil' => $func->perfil,
                    ]);
                }
            }

        } catch (\Throwable $e) {
            Yii::error("Erro no JWT (User Funcionario): " . $e->getMessage(), __METHOD__);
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

        return null;
    }

    public static function findByEmail($email)
    {
        $func = Funcionario::findOne(['email' => $email, 'ativo' => 1]);
        if ($func) {
            return new static([
                'id' => $func->id_funcionario,
                'email' => $func->email,
                'senha' => $func->senha,
                'perfil' => $func->perfil,
            ]);
        }

        return null;
    }

    public function getId()
    {
        return $this->perfil . '_' . $this->id;
    }

    public function getRealId()
    {
        if (str_contains($this->id, '_')) {
            return (int) explode('_', $this->id)[1];
        }
        return (int) $this->id;
    }

    public function getIdFuncionario()
    {
        return $this->getRealId();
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

    public function getTipo()
    {
        return $this->perfil;
    }

    public function getNome()
    {
        $func = Funcionario::findOne(['id_funcionario' => $this->getRealId()]);
        return $func->nome ?? ucfirst($this->perfil);
    }
}
