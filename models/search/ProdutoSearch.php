<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Produto;

/**
 * ProdutoSearch represents the model behind the search form of `app\models\Produto`.
 */
class ProdutoSearch extends Produto
{
    public $filtro_geral; 
    public $preco_min;
    public $preco_max;
    public $disponivel; // Substituiu em_stock por disponivel
    public $marca;
    public $tag;
    public $clienteMode = false;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_produto', 'id_categoria'], 'integer'],
            [['nome', 'descricao', 'marca', 'filtro_geral', 'created_at', 'updated_at'], 'safe'],
            [['preco', 'preco_min', 'preco_max'], 'number'],
            [['disponivel'], 'boolean'], // Substituiu em_stock por disponivel
            [['tag'], 'safe'],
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
        $query = Produto::find()->joinWith(['categoria']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filtros globais (comuns a todos)
        $query->andFilterWhere([
            'produto.id_produto' => $this->id_produto,
            'produto.preco' => $this->preco,
            'produto.id_categoria' => $this->id_categoria,
        ]);

        $query->andFilterWhere(['like', 'produto.nome', $this->nome]);

        if (!empty($this->tag)) {
            $query->andFilterWhere(['like', 'categoria.nome', $this->tag]);
        }

        // Filtros específicos para clientes
        if ($this->clienteMode) {
            if ($this->preco_min !== null && $this->preco_min !== '') {
                $query->andWhere(['>=', 'preco', $this->preco_min]);
            }

            if ($this->preco_max !== null && $this->preco_max !== '') {
                $query->andWhere(['<=', 'preco', $this->preco_max]);
            }

            if ($this->disponivel !== null && $this->disponivel !== '') {
                if ((int)$this->disponivel === 1) {
                    $query->andWhere(['produto.disponivel' => 1]);
                } elseif ((int)$this->disponivel === 0) {
                    $query->andWhere(['produto.disponivel' => 0]);
                }
            }
        } else {
            // Filtros para funcionários
            switch ($this->filtro_geral) {
                case 'ultimos_7':
                    $query->andWhere(['>=', 'created_at', date('Y-m-d H:i:s', strtotime('-7 days'))]);
                    break;
                case 'ultimos_30':
                    $query->andWhere(['>=', 'created_at', date('Y-m-d H:i:s', strtotime('-30 days'))]);
                    break;
                case 'atualizados_10':
                    $query->andWhere(['>=', 'updated_at', date('Y-m-d', strtotime('-10 days'))]);
                    break;
                case 'disponiveis':
                   $query->andWhere(['produto.disponivel' => 1]);
                    break;
                case 'indisponiveis':
                   $query->andWhere(['produto.disponivel' => 0]);
                    break;

                case 'promocoes':
                    $query->joinWith('categoria')->andWhere(['like', 'categoria.nome', 'promo']);
                    break;
                case 'mais_caros':
                    $dataProvider->sort->defaultOrder = ['preco' => SORT_DESC];
                    break;
                case 'mais_baratos':
                    $dataProvider->sort->defaultOrder = ['preco' => SORT_ASC];
                    break;
            }
        }

        // Funciona para ambos os perfis
        $query->andFilterWhere(['like', 'marca', $this->marca]);
        $query->andFilterWhere(['like', 'descricao', $this->tag]);

          $query->orderBy(new \yii\db\Expression('em_promocao DESC, RAND()'));


        return $dataProvider;
    }
}
