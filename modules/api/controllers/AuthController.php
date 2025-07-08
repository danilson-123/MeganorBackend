<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\modules\api\models\ApiCliente;

class AuthController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Sempre JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        // Métodos permitidos
        $behaviors['verbs'] = [
            'class' => VerbFilter::class,
            'actions' => [
                'login' => ['POST'],
                'pedir-redefinicao' => ['POST'],
                'redefinir-senha' => ['POST'],
            ],
        ];

        // Ações públicas não requerem autenticação
        unset($behaviors['authenticator']);

        return $behaviors;
    }

    public function actionLogin()
    {
        $request = Yii::$app->request;
        $email = $request->post('email');
        $senha = $request->post('senha');

        /** @var ApiCliente|null $cliente */
        $cliente = ApiCliente::findByEmail($email);

        if (!$cliente || !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])) {
            Yii::$app->response->statusCode = 401;
            return ['erro' => 'Credenciais inválidas ou acesso negado.'];
        }

        if (!$cliente->validatePassword($senha)) {
            Yii::$app->response->statusCode = 401;
            return ['erro' => 'Email ou palavra-passe incorretos.'];
        }

        // Gera token JWT
        $jwt = Yii::$app->jwt;
        $token = $jwt->generateToken([
            'uid' => $cliente->id,
            'perfil' => $cliente->perfil,
        ]);

        // Login sem sessão (stateless)
        Yii::$app->user->login($cliente, 0);

        // Migração do carrinho temporário
        $idTemp = $request->getHeaders()->get('X-TEMP-ID');
        Yii::info("Tentativa de migração de carrinho - idTemp: $idTemp, userId: {$cliente->id}");

        if ($idTemp) {
            $carrinhoTemp = \app\models\Carrinho::findOne(['id_temp' => $idTemp]);
            if ($carrinhoTemp) {
                $carrinhoCliente = \app\models\Carrinho::findOne(['id_cliente' => $cliente->id]);

                if (!$carrinhoCliente) {
                    // Converte carrinho temporário para cliente
                    $carrinhoTemp->id_cliente = $cliente->id;
                    $carrinhoTemp->id_temp = null;
                    if ($carrinhoTemp->save(false)) {
                        Yii::info("Carrinho temporário convertido para cliente");
                    }
                } else {
                    // Migra itens
                    $itensMigrados = 0;
                    foreach ($carrinhoTemp->itemcarrinhos as $item) {
                        $item->id_carrinho = $carrinhoCliente->id_carrinho;
                        if ($item->save(false)) {
                            $itensMigrados++;
                        }
                    }
                    Yii::info("Itens migrados: $itensMigrados");

                    $carrinhoTemp->delete();
                    Yii::info("Carrinho temporário removido após migração");
                }
            }
        }

        return [
            'token' => $token,
            'nome' => $cliente->getNome(),
            'email' => $cliente->email,
            'perfil' => $cliente->perfil,
        ];
    }

    public function actionPedirRedefinicao()
    {
        $email = Yii::$app->request->post('email');

        $cliente = \app\models\Cliente::findOne(['email' => $email, 'ativo' => 1]);

        if (!$cliente || !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])) {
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

        if (!$cliente || !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])) {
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
