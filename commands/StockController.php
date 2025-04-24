<?php

namespace app\commands;

use yii\console\Controller;
use Yii;

class StockController extends Controller
{
    public function actionVerificarBaixo($limite = 5)
    {
        $variacoesCriticas = \app\models\VariacaoProduto::find()
            ->where(['<', 'stock', $limite])
            ->all();

        if (empty($variacoesCriticas)) {
            echo "📦 Todos os produtos estão com stock suficiente.\n";
            return;
        }

        $funcionarios = \app\models\Funcionario::find()
            ->where(['perfil' => ['gerente', 'secretario']])
            ->andWhere(['ativo' => 1])
            ->all();

        foreach ($funcionarios as $funcionario) {
            foreach ($variacoesCriticas as $vp) {
                $produto = $vp->produto ?? null;
                $nomeProduto = $produto ? $produto->nome : 'Produto Desconhecido';

                $mensagem = "O produto '{$nomeProduto}' (ID Variação: {$vp->id_variacaoproduto}) está com stock crítico: {$vp->stock} unidades.";

                // Evita duplicações
                $existe = \app\models\Notificacao::find()
                    ->where([
                        'id_funcionario' => $funcionario->id_funcionario,
                        'id_referencia' => $vp->id_variacaoproduto,
                        'tipo' => 'stock',
                        'lida' => 0
                    ])
                    ->exists();

                if (!$existe) {
                    $notificacao = new \app\models\Notificacao();
                    $notificacao->titulo = "⚠️ Stock Baixo";
                    $notificacao->mensagem = $mensagem;
                    $notificacao->tipo = 'stock';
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
                        ->setSubject("⚠️ Stock Baixo - {$nomeProduto}")
                        ->setTextBody("Atenção {$funcionario->nome},\n\n{$mensagem}\n\nAcesse o sistema para mais detalhes.")
                        ->send();
                } catch (\Throwable $e) {
                    Yii::error("Erro ao enviar alerta de stock baixo: " . $e->getMessage());
                }

                echo "🔔 Notificação enviada para: {$funcionario->nome}\n";
            }
        }
    }
}
