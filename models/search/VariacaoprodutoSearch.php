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
    public $disponivel;
    public $clienteMode = false;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_variacao', 'id_produto'], 'integer'],
            [['cor', 'nome_produto', 'categoria_nome', 'marca_produto'], 'safe'],
            [['disponivel'], 'boolean'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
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
        $query = Variacaoproduto::find()->joinWith(['categoria']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
             'pagination' => [
        'pageSize' => 12,
    ],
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
            ->andFilterWhere(['like', 'produto.nome', $this->nome_produto])
            ->andFilterWhere(['like', 'categoria.nome', $this->categoria_nome])
            ->andFilterWhere(['like', 'produto.marca', $this->marca_produto]);

        if ($this->disponivel !== null && $this->disponivel !== '') {
            $query->andWhere(['produto.disponivel' => $this->disponivel]);
        }

        if ($this->clienteMode) {
    $query->andWhere(['produto.disponivel' => true]);
}


        return $dataProvider;
    }
}