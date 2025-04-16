<?php

namespace app\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Produto;

/**
 * ProdutoSearch represents the model behind the search form of `app\models\Produto`.
 */
class ProdutoSearch extends Produto
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_produto', 'stock', 'id_categoria'], 'integer'],
            [['nome', 'descricao', 'created_at', 'updated_at'], 'safe'],
            [['preco'], 'number'],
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
        $query = Produto::find();
    
        // 🔐 Caso queira esconder produtos inativos do cliente
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->andWhere(['ativo' => 1]); // Apenas produtos ativos visíveis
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
            'id_produto' => $this->id_produto,
            'preco' => $this->preco,
            'stock' => $this->stock,
            'id_categoria' => $this->id_categoria,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    
        $query->andFilterWhere(['like', 'nome', $this->nome])
              ->andFilterWhere(['like', 'descricao', $this->descricao]);
    
        return $dataProvider;
    }
    
}
