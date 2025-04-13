<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\Logalteracoes;

class Auditoria extends Component
{
    /**
     * Regista uma alteração crítica no sistema.
     *
     * @param string $entidade Nome da entidade (ex: Cliente, Produto, etc.)
     * @param string $descricao Descrição da alteração realizada
     */
    public static function registar($entidade, $descricao)
    {
        $log = new Logalteracoes();
        $log->entidade = $entidade;
        $log->descricao = $descricao;
        $log->data = date('Y-m-d H:i:s');
        $log->id_funcionario = Yii::$app->user->identity->id_funcionario ?? null;
        $log->save(false); // evitar falhas por validações (ex: campo opcional)
    }
}
