<?php

namespace app\commands;

use Yii;
use yii\console\Controller;

class EmailController extends Controller
{
    public function actionMensagemCliente($toEmail, $nome, $assunto, $conteudo)
    {
        $send = Yii::$app->mailer->compose('mensagem-cliente', [
            'nome' => $nome,
            'assunto' => $assunto,
            'conteudo' => $conteudo,
        ])
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor - Sistema'])
        ->setTo($toEmail)
        ->setSubject($assunto)
        ->send();

        if ($send) {
            echo " Email enviado com sucesso para {$toEmail}.\n";
        } else {
            echo " Falha ao enviar email para {$toEmail}.\n";
        }
    }
    public function actionCarrinhoAbandonado($diasInatividade = 3)
    {
        // Caminho correto para runtime/logs
        $logDir = Yii::getAlias('@runtime/logs');
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
    
        $debugLog = $logDir . '/carrinho.log';
        file_put_contents($debugLog, "[" . date('Y-m-d H:i:s') . "] Comando iniciado\n", FILE_APPEND);
    
        try {
            echo " Iniciando verificação...\n";
            file_put_contents($debugLog, "Verificação iniciada...\n", FILE_APPEND);
    
            $limite = date('Y-m-d H:i:s', strtotime("-$diasInatividade days"));
    
            $carrinhos = (new \yii\db\Query())
                ->select([
                    'carrinho.id_carrinho',
                    'carrinho.updated_at',
                    'cliente.nome',
                    'cliente.email',
                    'cliente.id_cliente'
                ])
                ->from('carrinho')
                ->innerJoin('cliente', 'cliente.id_cliente = carrinho.id_cliente')
                ->leftJoin('pedido', 'pedido.id_cliente = carrinho.id_cliente AND pedido.created_at > carrinho.updated_at')
                ->andWhere(['<', 'carrinho.updated_at', $limite])
                ->andWhere(['pedido.id_pedido' => null])
                ->all();
    
            file_put_contents($debugLog, "Carrinhos encontrados: " . count($carrinhos) . "\n", FILE_APPEND);
    
            if (empty($carrinhos)) {
                echo "⚠️ Nenhum carrinho abandonado encontrado.\n";
                file_put_contents($debugLog, "⚠️ Nenhum carrinho abandonado encontrado.\n", FILE_APPEND);
                return;
            }
    
            foreach ($carrinhos as $carrinho) {
                $email = $carrinho['email'];
                $nome = $carrinho['nome'];
                $idCarrinho = $carrinho['id_carrinho'];
                $idCliente = $carrinho['id_cliente'];
    
                // Verifica se já foi enviado nos últimos 3 dias
                $lembreteExistente = (new \yii\db\Query())
                    ->from('lembrete_carrinho')
                    ->where(['id_carrinho' => $idCarrinho, 'id_cliente' => $idCliente])
                    ->andWhere(['>=', 'enviado_em', date('Y-m-d H:i:s', strtotime('-3 days'))])
                    ->exists();
    
                if ($lembreteExistente) {
                    echo "⏭️ Lembrete já enviado recentemente para: $email\n";
                    file_put_contents($debugLog, "⏭️ PULADO: já enviado para $email\n", FILE_APPEND);
                    continue;
                }
    
                echo "📬 Enviando para $email...\n";
                file_put_contents($debugLog, "📬 Enviando para $email...\n", FILE_APPEND);
    
                try {
                    $enviado = Yii::$app->mailer->compose('carrinho-abandonado', [
                            'nome' => $nome,
                        ])
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($email)
                        ->setSubject('Você esqueceu produtos no carrinho')
                        ->send();
    
                    if ($enviado) {
                        echo "✅ Enviado com sucesso para: $email\n";
                        file_put_contents($debugLog, "✅ SUCESSO: enviado para $email\n", FILE_APPEND);
    
                        Yii::$app->db->createCommand()->insert('lembrete_carrinho', [
                            'id_carrinho' => $idCarrinho,
                            'id_cliente' => $idCliente,
                            'enviado_em' => date('Y-m-d H:i:s'),
                        ])->execute();
                    } else {
                        echo "❌ Falha ao enviar para: $email\n";
                        file_put_contents($debugLog, "❌ ERRO ao enviar para $email\n", FILE_APPEND);
                    }
    
                } catch (\Throwable $e) {
                    echo "❌ Exceção ao enviar para $email: " . $e->getMessage() . "\n";
                    file_put_contents($debugLog, "❌ EXCEÇÃO: {$e->getMessage()}\n", FILE_APPEND);
                }
            }
    
        } catch (\Exception $e) {
            echo "❌ Erro geral: " . $e->getMessage() . "\n";
            file_put_contents($debugLog, "❌ ERRO GERAL: {$e->getMessage()}\n", FILE_APPEND);
        }
    }
    
    public function actionNotificarInstalacao($idPedido)
{
    $pedido = \app\models\Pedido::findOne($idPedido);
    if (!$pedido || !$pedido->cliente) {
        echo "❌ Pedido ou cliente não encontrado.\n";
        return;
    }

    $instalacao = \app\models\Instalacao::find()->where(['id_pedido' => $idPedido])->one();
    if (!$instalacao) {
        echo "❌ Instalação não encontrada.\n";
        return;
    }

    if ($instalacao->status === 'agendada') {
        $view = 'instalacao-agendada';
        $assunto = "Agendamento da instalação - Pedido #{$pedido->id_pedido}";
    } elseif ($instalacao->status === 'concluida') {
        $view = 'instalacao-concluida';
        $assunto = "Instalação concluída - Pedido #{$pedido->id_pedido}";
    } else {
        echo "⏳ Status da instalação não requer notificação.\n";
        return;
    }

    $enviado = Yii::$app->mailer->compose($view, [
            'nome' => $pedido->cliente->nome,
            'data' => Yii::$app->formatter->asDate($instalacao->data_agendada),
            'hora' => $instalacao->hora
        ])
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
        ->setTo($pedido->cliente->email)
        ->setSubject($assunto)
        ->send();

    if ($enviado) {
        echo "✅ E-mail enviado com sucesso para {$pedido->cliente->email}.\n";
    } else {
        echo "❌ Falha ao enviar e-mail.\n";
    }
}

    
    
}
