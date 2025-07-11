<?php

namespace app\modules\api\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;
use app\models\Cliente;
use app\models\Endereco; 

class ApiCliente extends BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $email;
    public $senha;
    public $perfil;
    public $desconto_percentual;

    /**
     * Retorna o Cliente ActiveRecord real
     */
    public function getClienteModel()
    {
        return Cliente::findOne(['id_cliente' => $this->getRealId(), 'ativo' => 1]);
    }

    /**
     * Relação de endereços do cliente
     */
    public function getEnderecos()
    {
        $cliente = $this->getClienteModel();
        if ($cliente) {
            return $cliente->getEnderecos()->all();
        }
        return [];
    }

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
                    'email' => $cliente->email,
                    'senha' => $cliente->senha,
                    'perfil' => $cliente->perfil,
                    'desconto_percentual' => $cliente->desconto_percentual,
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

            if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
                return self::findIdentity('cliente_' . $userId);
            }

        } catch (\Throwable $e) {
            Yii::error("Erro no JWT (ApiCliente): " . $e->getMessage(), __METHOD__);
            return null;
        }

        return null;
    }

    public static function findByUsername($username)
    {
        $cliente = Cliente::findOne(['email' => $username, 'ativo' => 1]);
        if ($cliente) {
            return new static([
                'id' => $cliente->id_cliente,
                'username' => $cliente->email,
                'email' => $cliente->email,
                'senha' => $cliente->senha,
                'perfil' => $cliente->perfil,
                'desconto_percentual' => $cliente->desconto_percentual,
            ]);
        }
        return null;
    }

    public static function findByEmail($email)
    {
        $cliente = Cliente::findOne(['email' => $email, 'ativo' => 1]);
        if ($cliente) {
            return new static([
                'id' => $cliente->id_cliente,
                'username' => $cliente->email,
                'email' => $cliente->email,
                'senha' => $cliente->senha,
                'perfil' => $cliente->perfil,
                'desconto_percentual' => $cliente->desconto_percentual,
            ]);
        }
        return null;
    }

    public function getId()
    {
        return 'cliente_' . $this->id;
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
        $cliente = $this->getClienteModel();
        return $cliente ? $cliente->nome : 'Cliente';
    }

    public function getNif()
{
    $cliente = $this->getClienteModel();
    return $cliente ? $cliente->nif : null;
}

}
