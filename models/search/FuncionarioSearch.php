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
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_funcionario', 'ativo'], 'integer'],
            [['nome', 'email', 'senha', 'perfil', 'filtroStatus', 'filtroPerfil'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     * @param string|null $formName Form name to be used into `->load()` method.
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Funcionario::find()
        ->with(['logalteracoes', 'notificacaos']); 

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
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

            // Filtro adicional: ativo/inativo
        if ($this->filtroStatus !== null && $this->filtroStatus !== '') {
            $query->andWhere(['ativo' => $this->filtroStatus]);
        }

        // Filtro adicional: perfil
        if ($this->filtroPerfil !== null && $this->filtroPerfil !== '') {
            $query->andWhere(['perfil' => $this->filtroPerfil]);
        }

        return $dataProvider;
    }
}
