<?php

namespace app\commands;

use yii\console\Controller;
use yii\helpers\Console;
use app\models\Notificacao;
use app\models\NotificacaoOcultaCliente;

class NotificacaoController extends Controller
{
    /**
     * Remove definitivamente notificações que foram ocultadas há mais de 60 dias pelo cliente.
     * A notificação é considerada exclusiva do cliente e pode ser apagada por completo.
     */
    public function actionLimparOcultasAntigas()
    {
        $dataLimite = date('Y-m-d H:i:s', strtotime('-60 days'));

        // Buscar todas as notificações que foram ocultadas há mais de 2 meses
        $ocultadasAntigas = NotificacaoOcultaCliente::find()
            ->where(['<', 'ocultada_em', $dataLimite])
            ->all();

        $total = 0;

        foreach ($ocultadasAntigas as $oculta) {
            // Busca a notificação associada
            $notificacao = Notificacao::findOne($oculta->id_notificacao);

            // Confirma que a notificação pertence ao cliente que ocultou
            if ($notificacao && $notificacao->id_cliente == $oculta->id_cliente) {
                if ($notificacao->delete()) {
                    $total++;
                }
            }
        }

        $this->stdout("Notificações totalmente apagadas: $total\n", Console::FG_GREEN);
    }
}
