<?php

namespace app\models;

use Yii;
use yii\base\Model;

class PedidoRedefinirSenhaForm extends Model
{
    public $email;

    public function rules()
    {
        return [
            [['email'], 'required'],
            [['email'], 'email'],
        ];
    }

    public function enviarEmail()
    {
        $cliente = \app\models\Cliente::findOne(['email' => $this->email, 'ativo' => 1]);
        if (!$cliente) return false;

        $cliente->gerarTokenRedefinicao();
        if (!$cliente->save(false)) return false;

        return Yii::$app
            ->mailer
            ->compose('email_redefinir_senha', ['cliente' => $cliente])
            ->setFrom([Yii::$app->params['adminEmail'] => 'Suporte'])
            ->setTo($cliente->email)
            ->setSubject('Redefinir palavra-passe')
            ->send();
    }
}
