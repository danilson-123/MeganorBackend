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

        // Métodos HTTP permitidos
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'login' => ['POST'],
                'pedir-redefinicao' => ['POST'],
                'redefinir-senha' => ['POST'],
            ],
        ];

        // Remove autenticação para ações públicas
        unset($behaviors['authenticator']);

        return $behaviors;
    }

 public function actionLogin()
{
    $request = Yii::$app->request;
    $email = $request->post('email');
    $senha = $request->post('senha');

    $user = User::findByEmail($email);

    if (!$user || !in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
        Yii::$app->response->statusCode = 401;
        return ['erro' => 'Credenciais inválidas ou acesso negado.'];
    }

    if (!Yii::$app->security->validatePassword($senha, $user->senha)) {
        Yii::$app->response->statusCode = 401;
        return ['erro' => 'Email ou palavra-passe incorretos.'];
    }

    // Geração do token JWT
    $jwt = Yii::$app->jwt;
    $token = $jwt->generateToken([
        'uid' => $user->id,
        'perfil' => $user->perfil,
    ]);

    // Migração do carrinho temporário
    $idTemp = $request->getHeaders()->get('X-TEMP-ID');
    Yii::info("Tentativa de migração de carrinho - idTemp: $idTemp, userId: {$user->id}");

    if ($idTemp) {
        $carrinhoTemp = \app\models\Carrinho::findOne(['id_temp' => $idTemp]);
        if ($carrinhoTemp) {
            $carrinhoCliente = \app\models\Carrinho::findOne(['id_cliente' => $user->id]);
            if (!$carrinhoCliente) {
                $carrinhoTemp->id_cliente = $user->id;
                $carrinhoTemp->id_temp = null;
                if ($carrinhoTemp->save(false)) {
                    Yii::info("Carrinho temporário convertido para cliente");
                }
            } else {
                $itensMigrados = 0;
                foreach ($carrinhoTemp->itemcarrinhos as $item) {
                    $item->id_carrinho = $carrinhoCliente->id_carrinho;
                    if ($item->save(false)) {
                        $itensMigrados++;
                    }
                }
                Yii::info("Itens migrados: $itensMigrados");

                if ($carrinhoTemp->delete()) {
                    Yii::info("Carrinho temporário removido após migração");
                }
            }
        }
    }

    return [
        'token' => $token,
        'nome' => $user->getNome(),
        'email' => $user->email,
        'perfil' => $user->perfil,
    ];
}


    public function actionPedirRedefinicao()
    {
        $email = Yii::$app->request->post('email');

        $cliente = \app\models\Cliente::findOne([
            'email' => $email,
            'ativo' => 1,
        ]);

        if (
            !$cliente ||
            !$cliente instanceof \app\models\Cliente ||
            !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])
        ) {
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

        if (
            !$cliente ||
            !$cliente instanceof \app\models\Cliente ||
            !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])
        ) {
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
