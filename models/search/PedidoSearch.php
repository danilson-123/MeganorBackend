<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Pedido;

/**
 * PedidoSearch represents the model behind the search form of `app\models\Pedido`.
 */
class PedidoSearch extends Pedido
{
    public $filtro_geral;
    public $nome_cliente;
public $nome_metodo;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pedido', 'id_cliente', 'id_endereco', 'id_metodo', 'id_envio', 'pagamento_confirmado'], 'integer'],
            [['data_pedido', 'status', 'data_confirmacao_pagamento', 'created_at', 'updated_at', 'filtro_geral', 'nome_cliente', 'nome_metodo'], 'safe'],
            [['total'], 'number'],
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
    $query = Pedido::find()->joinWith(['cliente', 'metodo']);

    // Restringe resultados para o cliente autenticado
    if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
        $query->andWhere(['pedido.id_cliente' => Yii::$app->user->identity->id]);
    }

   $dataProvider = new ActiveDataProvider([
    'query' => $query,
     'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => ['id_pedido' => SORT_DESC], // <-- ordena do mais recente para o mais antigo
    ],
]);


    $this->load($params, $formName);

    if (!$this->validate()) {
        return $dataProvider;
    }

    $query->andFilterWhere([
        'pedido.id_pedido' => $this->id_pedido,
        'pedido.id_cliente' => $this->id_cliente,
        'pedido.data_pedido' => $this->data_pedido,
        'pedido.total' => $this->total,
        'pedido.id_endereco' => $this->id_endereco,
        'pedido.id_metodo' => $this->id_metodo,
        'pedido.id_envio' => $this->id_envio,
        'pedido.pagamento_confirmado' => $this->pagamento_confirmado,
        'pedido.data_confirmacao_pagamento' => $this->data_confirmacao_pagamento,
        'pedido.created_at' => $this->created_at,
        'pedido.updated_at' => $this->updated_at,
    ]);

    $query->andFilterWhere(['like', 'status', $this->status])
        ->andFilterWhere(['like', 'cliente.nome', $this->nome_cliente])
        ->andFilterWhere(['like', 'metodopagamento.nome', $this->nome_metodo]);

    if ($this->filtro_geral) {
        switch ($this->filtro_geral) {
            case 'hoje':
                $query->andWhere(['between', 'data_pedido', date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]);
                break;
            case 'ultimos_7':
                $query->andWhere(['>=', 'data_pedido', date('Y-m-d', strtotime('-7 days'))]);
                break;
            case 'ultimos_30':
                $query->andWhere(['>=', 'data_pedido', date('Y-m-d', strtotime('-30 days'))]);
                break;
            case 'Pendente':
            case 'Confirmado':
            case 'Enviado':
            case 'Entregue':
            case 'Cancelado':
                $query->andWhere(['status' => $this->filtro_geral]);
                break;
        }
    }

    return $dataProvider;
}
}
