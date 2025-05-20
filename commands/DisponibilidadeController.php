<?php

namespace app\commands;

use yii\console\Controller;
use Yii;

class DisponibilidadeController extends Controller
{
    /**
     * Verifica produtos indisponíveis (stock = 0) e notifica os funcionários
     */
    public function actionVerificarIndisponiveis()
    {
        // Buscar variações com stock igual a zero (indisponíveis)
        $variacoesIndisponiveis = \app\models\VariacaoProduto::find()
            ->where(['stock' => 0])
            ->all();

        if (empty($variacoesIndisponiveis)) {
            echo "📦 Todos os produtos estão disponíveis.\n";
            return;
        }

        // Buscar funcionários (gerente e secretario) ativos para notificação
        $funcionarios = \app\models\Funcionario::find()
            ->where(['perfil' => ['gerente', 'secretario']])
            ->andWhere(['ativo' => 1])
            ->all();

        foreach ($funcionarios as $funcionario) {
            foreach ($variacoesIndisponiveis as $vp) {
                $produto = $vp->produto ?? null;
                $nomeProduto = $produto ? $produto->nome : 'Produto Desconhecido';

                $mensagem = "O produto '{$nomeProduto}' (ID Variação: {$vp->id_variacaoproduto}) está indisponível (stock: 0).";

                // Evita duplicações de notificações
                $existe = \app\models\Notificacao::find()
                    ->where([
                        'id_funcionario' => $funcionario->id_funcionario,
                        'id_referencia' => $vp->id_variacaoproduto,
                        'tipo' => 'disponibilidade',
                        'lida' => 0
                    ])
                    ->exists();

                if (!$existe) {
                    $notificacao = new \app\models\Notificacao();
                    $notificacao->titulo = "⚠️ Produto Indisponível";
                    $notificacao->mensagem = $mensagem;
                    $notificacao->tipo = 'disponibilidade';
                    $notificacao->data_envio = date('Y-m-d H:i:s');
                    $notificacao->id_funcionario = $funcionario->id_funcionario;
                    $notificacao->id_referencia = $vp->id_variacaoproduto;
                    $notificacao->lida = 0;
                    $notificacao->save(false);
                }

                // Enviar e-mail
                try {
                    Yii::$app->mailer->compose()
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($funcionario->email)
                        ->setSubject("⚠️ Produto Indisponível - {$nomeProduto}")
                        ->setTextBody("Atenção {$funcionario->nome},\n\n{$mensagem}\n\nAcesse o sistema para mais detalhes.")
                        ->send();
                } catch (\Throwable $e) {
                    Yii::error("Erro ao enviar alerta de produto indisponível: " . $e->getMessage());
                }

                echo "🔔 Notificação enviada para: {$funcionario->nome}\n";
            }
        }
    }
}
