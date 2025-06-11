<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Metodoenvio;

/**
 * MetodoenvioSearch represents the model behind the search form of `app\models\Metodoenvio`.
 */
class MetodoenvioSearch extends Metodoenvio
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_envio', 'ativo'], 'integer'],
            [['nome', 'prazo_estimado'], 'safe'],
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
    $query = Metodoenvio::find()->joinWith('pedidos');

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    $query->andFilterWhere([
        'id_envio' => $this->id_envio,
        'ativo' => $this->ativo,
    ]);

    $query->andFilterWhere(['like', 'nome', $this->nome])
          ->andFilterWhere(['like', 'prazo_estimado', $this->prazo_estimado]);

    return $dataProvider;
}

}
