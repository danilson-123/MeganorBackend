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
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_pedido', 'id_cliente', 'id_endereco', 'id_metodo', 'id_envio', 'pagamento_confirmado'], 'integer'],
            [['data_pedido', 'status', 'data_confirmacao_pagamento', 'created_at', 'updated_at'], 'safe'],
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
        $query = Pedido::find();
    
        // Restringe resultados para o cliente autenticado
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->andWhere(['id_cliente' => Yii::$app->user->identity->id]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'id_pedido' => $this->id_pedido,
            'id_cliente' => $this->id_cliente,
            'data_pedido' => $this->data_pedido,
            'total' => $this->total,
            'id_endereco' => $this->id_endereco,
            'id_metodo' => $this->id_metodo,
            'id_envio' => $this->id_envio,
            'pagamento_confirmado' => $this->pagamento_confirmado,
            'data_confirmacao_pagamento' => $this->data_confirmacao_pagamento,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    
        $query->andFilterWhere(['like', 'status', $this->status]);
    
        return $dataProvider;
    }
    
}
