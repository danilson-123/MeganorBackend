<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Funcionario;

/**
 * FuncionarioSearch represents the model behind the search form of `app\models\Funcionario`.
 */
class FuncionarioSearch extends Funcionario
{
    public $filtroStatus;  
    public $filtroPerfil;

    public function rules()
    {
        return [
            [['id_funcionario', 'ativo'], 'integer'],
            [['nome', 'email', 'senha', 'perfil', 'filtroStatus', 'filtroPerfil'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = Funcionario::find()
            ->with(['logalteracoes', 'notificacaos']);

        // Restrição para secretários: só vê o próprio registro, a menos que tenha permissão
        if (Yii::$app->user->identity->perfil === Funcionario::PERFIL_SECRETARIO) {
            $usuario = Funcionario::find()
                ->with('permissaos')
                ->where(['id_funcionario' => Yii::$app->user->identity->id])
                ->one();

            if (!$usuario || !$usuario->temPermissao(\app\models\Permissao::FUNCIONARIO_ATUALIZAR)) {
                $query->andWhere(['id_funcionario' => $usuario->id_funcionario ?? 0]);
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_funcionario' => $this->id_funcionario,
            'ativo' => $this->ativo,
        ]);

        $query->andFilterWhere(['like', 'nome', $this->nome])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'perfil', $this->perfil]);

        if ($this->filtroStatus !== null && $this->filtroStatus !== '') {
            $query->andWhere(['ativo' => $this->filtroStatus]);
        }

        if ($this->filtroPerfil !== null && $this->filtroPerfil !== '') {
            $query->andWhere(['perfil' => $this->filtroPerfil]);
        }

        return $dataProvider;
    }
}
