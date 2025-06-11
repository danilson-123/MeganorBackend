<?php 

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\models\Produto;
use app\models\Notificacao;
use app\models\Funcionario;

class DisponibilidadeController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['verificar-baixo'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Apenas usuários autenticados
                    ],
                ],
            ],
        ];
    }

    public function actionVerificarBaixo()
    {
        $perfil = Yii::$app->user->identity->perfil ?? null;

        if (!in_array($perfil, ['gerente', 'secretario'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }

        // Buscar produtos indisponíveis (disponivel = 0)
        $produtosCriticos = Produto::find()
            ->where(['disponivel' => 0])
            ->all();

        if (empty($produtosCriticos)) {
            Yii::$app->session->setFlash('info', '📦 Todos os produtos estão disponíveis.');
            return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
        }

        $funcionarios = Funcionario::find()
            ->where(['perfil' => ['gerente', 'secretario']])
            ->andWhere(['ativo' => 1])
            ->all();

        foreach ($funcionarios as $funcionario) {
            foreach ($produtosCriticos as $produto) {
                $mensagem = "O produto '{$produto->nome}' (ID: {$produto->id_produto}) está indisponível.";

                // Verifica se já existe uma notificação igual não lida
                $existe = Notificacao::find()
                    ->where([
                        'id_funcionario' => $funcionario->id_funcionario,
                        'id_referencia' => $produto->id_produto,
                        'tipo' => 'disponivel',
                        'lida' => 0
                    ])
                    ->exists();

                if (!$existe) {
                    $notificacao = new Notificacao();
                    $notificacao->titulo = '⚠️ Produto Indisponível';
                    $notificacao->mensagem = $mensagem;
                    $notificacao->tipo = 'disponivel';
                    $notificacao->data_envio = date('Y-m-d H:i:s');
                    $notificacao->id_funcionario = $funcionario->id_funcionario;
                    $notificacao->id_referencia = $produto->id_produto;
                    $notificacao->lida = 0;
                    $notificacao->save(false);
                }

                // Envio de e-mail
                try {
                    Yii::$app->mailer->compose()
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($funcionario->email)
                        ->setSubject("⚠️ Produto Indisponível - {$produto->nome}")
                        ->setTextBody("Olá {$funcionario->nome},\n\n{$mensagem}\n\nAcesse o sistema para mais detalhes.")
                        ->send();
                } catch (\Throwable $e) {
                    Yii::error("Erro ao enviar alerta de produto indisponível: " . $e->getMessage());
                }
            }
        }

        Yii::$app->session->setFlash('success', '🔔 Verificação de disponibilidade realizada com sucesso. Notificações enviadas.');
        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }
}
