<?php

namespace app\commands;

use yii\console\Controller;
use yii\helpers\Console;
use app\models\Mensagem;
use yii\db\Query;

class MensagemController extends Controller
{
    /**
     * Limpa mensagens ocultadas há mais de 2 meses.
     */
    public function actionLimparOcultadas()
    {
        $limite = date('Y-m-d H:i:s', strtotime('-2 months'));

        $idsParaExcluir = (new Query())
            ->select('id_mensagem')
            ->from('mensagem_oculta_cliente')
            ->where(['<', 'ocultada_em', $limite])
            ->column();

        if (!empty($idsParaExcluir)) {
            Mensagem::deleteAll(['id_mensagem' => $idsParaExcluir]);
            Console::output("Mensagens excluídas: " . count($idsParaExcluir));
        } else {
            Console::output("Nenhuma mensagem para excluir.");
        }
    }
}
