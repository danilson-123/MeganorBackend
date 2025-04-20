<?php

namespace app\components;

use Yii;
use app\components\Auditoria;
use yii\base\Component;
use yii\log\Logger;

class Auditoria extends Component
{
    /**
     * Registra uma ação crítica no sistema (create, update, delete, etc.)
     *
     * @param string $acao Nome da ação realizada (ex: "Criação de funcionário")
     * @param string|null $detalhes Detalhes adicionais (ex: "ID: 12, Nome: João")
     */
    public static function registrar($acao, $detalhes = null)
    {
        $user = Yii::$app->user->identity ?? null;

        $mensagem = [
            'DATA' => date('Y-m-d H:i:s'),
            'USUÁRIO_ID' => $user->id ?? 'Visitante',
            'PERFIL' => $user->perfil ?? 'Desconhecido',
            'IP' => Yii::$app->request->userIP,
            'AÇÃO' => $acao,
        ];

        if (!empty($detalhes)) {
            $mensagem['DETALHES'] = $detalhes;
        }

        // Montar log legível
        $mensagemFormatada = '';
        foreach ($mensagem as $chave => $valor) {
            $mensagemFormatada .= "[$chave: $valor] ";
        }

        Yii::getLogger()->log($mensagemFormatada, Logger::LEVEL_WARNING, 'auditoria');
    }
}
