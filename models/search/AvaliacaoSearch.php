<?php

namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Avaliacao;

/**
 * AvaliacaoSearch represents the model behind the search form of `app\models\Avaliacao`.
 */
class AvaliacaoSearch extends Avaliacao
{
    public $data_inicio;
    public $data_fim;
    public $produto_nome;
    public $cliente_nome;
    public $data_avaliacao_range;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_avaliacao', 'id_cliente', 'id_variacao', 'nota'], 'integer'],
            [['comentario', 'data_avaliacao', 'data_inicio', 'data_fim', 'produto_nome', 'cliente_nome', 'data_avaliacao_range'], 'safe'],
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
        $query = Avaliacao::find()
        ->alias('a') // importante para alias do model principal
        ->joinWith(['cliente c']) // adiciona join com alias 'c'
        ->joinWith(['variacao.produto p']) // adiciona join com alias 'p'
        ->with(['cliente', 'variacao.produto']); // <-- carregamento obrigatório
    
        // Restringe resultados para o cliente autenticado
  if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $query->andWhere(['a.id_cliente' => Yii::$app->user->identity->id]);
        }
    
         $dataProvider = new ActiveDataProvider([
        'query' => $query,
         'pagination' => [
        'pageSize' => 10,
    ],
        'sort' => [
            'defaultOrder' => ['id_avaliacao' => SORT_DESC], // aqui está o ordenamento
        ],
    ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        // Filtros padrão
        $query->andFilterWhere([
            'a.id_avaliacao' => $this->id_avaliacao,
            'a.id_cliente' => $this->id_cliente,
            'a.id_variacao' => $this->id_variacao,
            'a.nota' => $this->nota,
            'a.data_avaliacao' => $this->data_avaliacao,
        ]);
    
        $query->andFilterWhere(['like', 'a.comentario', $this->comentario])
            ->andFilterWhere(['like', 'c.nome', $this->cliente_nome])
            ->andFilterWhere(['like', 'p.nome', $this->produto_nome]);
    
            if (!empty($this->data_avaliacao_range) && strpos($this->data_avaliacao_range, 'até') !== false) {
                [$start, $end] = array_map('trim', explode('até', $this->data_avaliacao_range));
                if ($start && $end) {
                    $query->andWhere(['between', 'a.data_avaliacao', $start, $end]);
                }
            }
            
    
        return $dataProvider;
    }
    
    
}
