<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Variacaoproduto;

/**
 * VariacaoprodutoSearch represents the model behind the search form of `app\models\Variacaoproduto`.
 */
class VariacaoprodutoSearch extends Variacaoproduto
{
    public $nome_produto;
    public $marca_produto;
    public $categoria_nome;
    public $estoque_baixo;
    
    public $clienteMode = false;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_variacao', 'id_produto'], 'integer'],
            [['cor', 'tamanho', 'motor', 'nome_produto', 'marca_produto', 'categoria_nome'], 'safe'],
            [['estoque_baixo'], 'boolean'],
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
        $query = Variacaoproduto::find()
        ->joinWith(['produto categoria' => function($q) {
            $q->joinWith('categoria');
        }]);
    
    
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
        ->andFilterWhere(['like', 'motor', $this->motor])
        ->andFilterWhere(['like', 'produto.nome', $this->nome_produto])
        ->andFilterWhere(['like', 'produto.marca', $this->marca_produto])
        ->andFilterWhere(['like', 'categoria.nome', $this->categoria_nome]);
    
           
        if ($this->estoque_baixo !== null && $this->estoque_baixo !== '') {
            $query->andWhere($this->estoque_baixo ? ['<=', 'produto.stock', 3] : ['>', 'produto.stock', 3]);
        }

        return $dataProvider;
    }
    
}
