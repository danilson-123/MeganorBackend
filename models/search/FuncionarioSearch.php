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

    // Restrição para secretários: só vê o próprio registro
   if (Yii::$app->user->identity->perfil === Funcionario::PERFIL_SECRETARIO) {
    $query->andWhere(['id_funcionario' => Yii::$app->user->identity->id]);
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
