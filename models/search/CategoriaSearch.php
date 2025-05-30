<?php

namespace app\models\search;
 
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Categoria;
use yii\db\Expression;

/**
 * CategoriaSearch represents the model behind the search form of `app\models\Categoria`.
 */
class CategoriaSearch extends Categoria
{ 
    public $filtroAvancado;
    public $temProdutos;
    public $produtosBaixoDisponivel; // ALTERADO: de produtosBaixoStock para produtosBaixoDisponivel
    public $maisProcuradas;
   

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_categoria'], 'integer'],
            [['nome', 'descricao'], 'safe'],
            [['filtroAvancado'], 'string'],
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
        $query = Categoria::find()
    ->alias('c')
    ->with(['produtos']); // Eager loading produtos


        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query->groupBy('c.id_categoria'),
             'pagination' => [
        'pageSize' => 12,
    ],
            'sort' => [
                'defaultOrder' => ['id_categoria' => SORT_DESC],
                'attributes' => [
                    'id_categoria',
                    'nome',
                    'descricao',
                    'views' => [
                        'asc' => ['c.views' => SORT_ASC],
                        'desc' => ['c.views' => SORT_DESC],
                    ]
                ]
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'c.id_categoria' => $this->id_categoria,
        ]);

        $query->andFilterWhere(['like', 'c.nome', $this->nome])
            ->andFilterWhere(['like', 'c.descricao', $this->descricao]);
            switch ($this->filtroAvancado) {
                case 'maisProcuradas':
                    $query->orderBy(['c.views' => SORT_DESC]);
                    break;
            
                case 'disponivelBaixo': // ALTERADO: de stockBaixo para disponivelBaixo
                    $query->joinWith('produtos p')
                          ->andWhere(['<', 'p.disponivel', 5]) // ALTERADO: p.stock → p.disponivel
                          ->groupBy('c.id_categoria');
                    break;
            
                case 'comProdutos':
                    $query->joinWith('produtos p')
                          ->having(['>', 'COUNT(p.id_produto)', 0])
                          ->groupBy('c.id_categoria');
                    break;
            
                case 'semProdutos':
                    $query->leftJoin('produto p', 'p.id_categoria = c.id_categoria')
                          ->having(['COUNT(p.id_produto)' => 0])
                          ->groupBy('c.id_categoria');
                    break;
            }
            
        return $dataProvider;
    }
}
