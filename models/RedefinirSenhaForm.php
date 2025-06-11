<?php

namespace app\models;

use yii\base\Model;
use app\models\Cliente;

class RedefinirSenhaForm extends Model
{
    public $novaSenha;
    public $confirmarSenha;
    public $cliente;

    public function __construct($token, $config = [])
    {
        $this->cliente = Cliente::findByPasswordResetToken($token);
        if (!$this->cliente) {
            throw new \yii\web\BadRequestHttpException('O link de redefinição é inválido ou expirou.');
        }

        parent::__construct($config);
    }

    public function rules()
    {
        return [
            [['novaSenha', 'confirmarSenha'], 'required'],
            [['novaSenha'], 'string', 'min' => 6],
            ['confirmarSenha', 'compare', 'compareAttribute' => 'novaSenha', 'message' => 'As palavras-passe não coincidem.'],
        ];
    }

    public function guardarNovaSenha()
    {
        $this->cliente->setPassword($this->novaSenha);
        $this->cliente->removePasswordResetToken();
        return $this->cliente->save(false);
    }
}
