<?php

namespace app\components;

use Yii;
use yii\base\Component;
use yii\log\Logger;
use app\models\Logalteracoes;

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
        $dataAtual = date('Y-m-d H:i:s');

        // Montar array para o log textual (ficheiro)
        $mensagem = [
            'DATA' => $dataAtual,
            'USUÁRIO_ID' => $user->id ?? 'Visitante',
            'PERFIL' => $user->perfil ?? 'Desconhecido',
            'IP' => Yii::$app->request->userIP,
            'AÇÃO' => $acao,
        ];
        if (!empty($detalhes)) {
            $mensagem['DETALHES'] = $detalhes;
        }

        // Log textual (ficheiro Yii2)
        $mensagemFormatada = '';
        foreach ($mensagem as $chave => $valor) {
            $mensagemFormatada .= "[$chave: $valor] ";
        }
        Yii::getLogger()->log($mensagemFormatada, Logger::LEVEL_WARNING, 'auditoria');

        // Log na base de dados (tabela logalteracoes)
        $log = new Logalteracoes();
        $log->entidade = self::extrairEntidade($acao);
        $log->descricao = $acao . (!empty($detalhes) ? " | $detalhes" : '');
        $log->data = $dataAtual;
        $log->id_funcionario = $user->id ?? null;
        $log->save(false); // usar false para ignorar validações se não forem necessárias
    }

    /**
     * Extrai automaticamente o nome da entidade com base na ação.
     * Exemplo: "Criação de funcionário" → "funcionário"
     */
    private static function extrairEntidade($acao)
    {
        preg_match('/\b(de|da|do)\s+(\w+)/iu', $acao, $matches);
        return $matches[2] ?? 'Desconhecido';
    }
}
