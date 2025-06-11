<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\models\User;
use yii\filters\VerbFilter;

class AuthController extends Controller
{
   public function behaviors()
{
    $behaviors = parent::behaviors();

    // Respostas sempre em JSON
    $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

    // Define os métodos HTTP permitidos por ação
    $behaviors['verbs'] = [
        'class' => VerbFilter::class,
        'actions' => [
            'login' => ['POST'],
            'pedir-redefinicao' => ['POST'],
            'redefinir-senha' => ['POST'],
        ],
    ];

    // Remove autenticação global (essas ações são públicas)
    unset($behaviors['authenticator']);

    return $behaviors;
}

    public function actionLogin()
    {
        $request = Yii::$app->request;
        $email = $request->post('email');
        $senha = $request->post('senha');

        $user = User::findByEmail($email);

        if (!$user || $user->perfil !== 'cliente') {
            Yii::$app->response->statusCode = 401;
            return ['erro' => 'Credenciais inválidas ou acesso negado.'];
        }

        if (!Yii::$app->security->validatePassword($senha, $user->senha)) {
            Yii::$app->response->statusCode = 401;
            return ['erro' => 'Email ou palavra-passe incorretos.'];
        }

        //Gerar o token com JwtService
        $jwt = Yii::$app->jwt;
        $token = $jwt->generateToken([
            'uid' => $user->id,
            'perfil' => $user->perfil,
        ]);

        return [
            'token' => $token,
            'nome' => $user->getNome(),
            'email' => $user->email,
        ];
    }

    public function actionPedirRedefinicao()
{
    $email = Yii::$app->request->post('email');
    
    $cliente = \app\models\Cliente::findOne([
        'email' => $email,
        'ativo' => 1,
    ]);

    if (!$cliente || !$cliente instanceof \app\models\Cliente) {
        Yii::$app->response->statusCode = 404;
        return ['erro' => 'Email não encontrado.'];
    }

    $cliente->gerarTokenRedefinicao();
    if (!$cliente->save(false)) {
        Yii::$app->response->statusCode = 500;
        return ['erro' => 'Erro ao gerar o token.'];
    }

    Yii::$app->mailer->compose('email_redefinir_senha', ['cliente' => $cliente])
        ->setFrom([Yii::$app->params['adminEmail'] => 'Meganor'])
        ->setTo($cliente->email)
        ->setSubject('Redefinir palavra-passe')
        ->send();

    return ['mensagem' => 'Email de redefinição enviado com sucesso.'];
}

public function actionRedefinirSenha()
{
    $token = Yii::$app->request->post('token');
    $nova = Yii::$app->request->post('novaSenha');
    $confirmar = Yii::$app->request->post('confirmarSenha');

    $cliente = \app\models\Cliente::findByPasswordResetToken($token);

    if (!$cliente || !$cliente instanceof \app\models\Cliente) {
        Yii::$app->response->statusCode = 400;
        return ['erro' => 'Token inválido ou expirado.'];
    }

    if ($nova !== $confirmar) {
        Yii::$app->response->statusCode = 422;
        return ['erro' => 'As palavras-passe não coincidem.'];
    }

    if (strlen($nova) < 6) {
        Yii::$app->response->statusCode = 422;
        return ['erro' => 'A palavra-passe deve ter pelo menos 6 caracteres.'];
    }

    $cliente->setPassword($nova);
    $cliente->removePasswordResetToken();

    if (!$cliente->save(false)) {
        Yii::$app->response->statusCode = 500;
        return ['erro' => 'Erro ao salvar nova palavra-passe.'];
    }

    return ['mensagem' => 'Palavra-passe atualizada com sucesso.'];
}

}
