<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;

class User extends BaseObject implements IdentityInterface
{
    public $id;
    public $username;
    public $senha;
    public $perfil;

    public static function findIdentity($id)
{
    // Garante que existe separador "_"
    if (!str_contains($id, '_')) {
        return null;
    }

    [$tipo, $realId] = explode('_', $id, 2); // Evita o erro de índice inexistente

    if ($tipo === 'cliente') {
        $cliente = Cliente::findOne(['id_cliente' => $realId, 'ativo' => 1]);
        if ($cliente) {
            return new static([
                'id' => $cliente->id_cliente,
                'username' => $cliente->email,
                'senha' => $cliente->senha,
                'perfil' => 'cliente',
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
        return null; // Se não usar token, ignore
    }

    public static function findByUsername($username)
{
    // Primeiro tenta logar como funcionário
    $func = Funcionario::findOne(['email' => $username, 'ativo' => 1]);
    if ($func) {
        return new static([
            'id' => $func->id_funcionario,
            'username' => $func->email,
            'senha' => $func->senha,
            'perfil' => $func->perfil, // 'secretario' ou 'gerente'
        ]);
    }

    // Depois tenta logar como cliente
    $cliente = Cliente::findOne(['email' => $username, 'ativo' => 1]);
    if ($cliente) {
        return new static([
            'id' => $cliente->id_cliente,
            'username' => $cliente->email,
            'senha' => $cliente->senha,
            'perfil' => 'cliente',
        ]);
    }

    return null;
}


public function getId()
{
    return $this->perfil . '_' . $this->id; // Ex: cliente_1, secretario_1, gerente_2
}


    public function getAuthKey()
    {
        return null; // Se não usar
    }

    public function validateAuthKey($authKey)
    {
        return true; // Se não usar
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
    if ($this->perfil === 'cliente') {
        $cliente = \app\models\Cliente::findOne(['id_cliente' => $this->id]);
        return $cliente->nome ?? 'Cliente';
    }

    if (in_array($this->perfil, ['secretario', 'gerente'])) {
        $func = \app\models\Funcionario::findOne(['id_funcionario' => $this->id]);
        return $func->nome ?? ucfirst($this->perfil);
    }

    return 'Usuário';
}


}  