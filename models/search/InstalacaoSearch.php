<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Instalacao;

/**
 * InstalacaoSearch represents the model behind the search form of `app\models\Instalacao`.
 */
class InstalacaoSearch extends Instalacao
{
    public $filtroStatus;
    public $pedido_id;
    public $data_agendada_inicio;
public $data_agendada_fim;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_instalacao', 'id_pedido', 'concluida', 'pedido_id'], 'integer'],
            [['data_agendada', 'status', 'filtroStatus', 'filtroConclusao', 'data_agendada_inicio', 'data_agendada_fim'], 'safe'],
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
    public function search($params)
    {
        $query = Instalacao::find()
         ->joinWith('pedido') // Necessário para aplicar filtros relacionados
         ->with(['pedido.cliente']); // Carregamento antecipado das relações
    
           // Se cliente, restringe aos próprios pedidos
             if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
           $query->joinWith('pedido p')->andWhere(['p.id_cliente' => Yii::$app->user->identity->id]);
         }

    
              $dataProvider = new ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => ['id_instalacao' => SORT_DESC], // <-- ordena do mais recente para o mais antigo
    ],
]);
    
        $this->load($params);
    
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'id_instalacao' => $this->id_instalacao,
            'id_pedido' => $this->id_pedido,
            'data_agendada' => $this->data_agendada,
            'concluida' => $this->concluida,
        ]);
    
        $query->andFilterWhere(['like', 'instalacao.status', $this->status]);


        if ($this->filtroStatus) {
            $query->andWhere(['instalacao.status' => $this->filtroStatus]);
        }

        if ($this->pedido_id) {
            $query->andWhere(['instalacao.id_pedido' => $this->pedido_id]);
        }
        if ($this->data_agendada_inicio && $this->data_agendada_fim) {
            $query->andFilterWhere(['between', 'data_agendada', $this->data_agendada_inicio, $this->data_agendada_fim]);
        } elseif ($this->data_agendada_inicio) {
            $query->andFilterWhere(['>=', 'data_agendada', $this->data_agendada_inicio]);
        } elseif ($this->data_agendada_fim) {
            $query->andFilterWhere(['<=', 'data_agendada', $this->data_agendada_fim]);
        }
        
        
    
        return $dataProvider;
    }    
    
}
