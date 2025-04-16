<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Variacaoproduto;

/**
 * VariacaoprodutoSearch represents the model behind the search form of `app\models\Variacaoproduto`.
 */
class VariacaoprodutoSearch extends Variacaoproduto
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_variacao', 'id_produto'], 'integer'],
            [['cor', 'tamanho', 'motor'], 'safe'],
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
        $query = Variacaoproduto::find();
    
        // Filtro passivo para clientes (opcional): só variações de produtos ativos
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->joinWith(['produto'])->andWhere(['produto.ativo' => 1]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'id_variacao' => $this->id_variacao,
            'id_produto' => $this->id_produto,
        ]);
    
        $query->andFilterWhere(['like', 'cor', $this->cor])
              ->andFilterWhere(['like', 'tamanho', $this->tamanho])
              ->andFilterWhere(['like', 'motor', $this->motor]);
    
        return $dataProvider;
    }
    
}
