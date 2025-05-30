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
        [['cor', 'manual_instrucao', 'video_instalacao', 'nome_produto', 'marca_produto', 'categoria_nome'], 'safe'],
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
    $query = Variacaoproduto::find()
        ->alias('v')
        ->joinWith(['produto p' => function ($q) {
            $q->joinWith('categoria c');
        }]);

    $dataProvider = new ActiveDataProvider([
        'query' => $query,
    ]);

    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    $query->andFilterWhere([
        'v.id_variacao' => $this->id_variacao,
        'v.id_produto' => $this->id_produto,
    ]);

    $query->andFilterWhere(['like', 'v.cor', $this->cor])
        ->andFilterWhere(['like', 'p.nome', $this->nome_produto])
        ->andFilterWhere(['like', 'p.marca', $this->marca_produto])
        ->andFilterWhere(['like', 'c.nome', $this->categoria_nome]);

    if ($this->disponivel !== null && $this->disponivel !== '') {
        $query->andWhere(['p.disponivel' => $this->disponivel]);
    }

    if ($this->clienteMode) {
        $query->andWhere(['p.disponivel' => true]);
    }

    return $dataProvider;
}

}