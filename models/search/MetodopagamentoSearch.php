<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Metodopagamento;

/**
 * MetodopagamentoSearch represents the model behind the search form of `app\models\Metodopagamento`.
 */
class MetodopagamentoSearch extends Metodopagamento
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_metodo', 'ativo'], 'integer'],
            [['nome'], 'safe'],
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
        $query = Metodopagamento::find();
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'id_metodo' => $this->id_metodo,
            'ativo' => $this->ativo,
        ]);
    
        $query->andFilterWhere(['like', 'nome', $this->nome]);
    
        return $dataProvider;
    }
}
