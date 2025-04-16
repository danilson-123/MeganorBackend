<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Itempedido;

/**
 * ItempedidoSearch represents the model behind the search form of `app\models\Itempedido`.
 */
class ItempedidoSearch extends Itempedido
{
    public $id_cliente;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_item', 'id_pedido', 'id_variacao', 'quantidade'], 'integer'],
            [['preco_unitario'], 'number'],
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
         $query = Itempedido::find()->joinWith(['pedido']);
     
         // Restringir para clientes: só ver itens dos seus pedidos
         if (Yii::$app->user->identity->perfil === 'cliente') {
             $query->andWhere(['pedido.id_cliente' => Yii::$app->user->identity->id]);
         }
     
         $dataProvider = new ActiveDataProvider([
             'query' => $query,
             'sort' => ['defaultOrder' => ['id_item' => SORT_DESC]],
         ]);
     
         $this->load($params);
     
         if (!$this->validate()) {
             return $dataProvider;
         }
     
         $query->andFilterWhere([
             'id_item' => $this->id_item,
             'id_pedido' => $this->id_pedido,
             'id_variacao' => $this->id_variacao,
             'quantidade' => $this->quantidade,
             'preco_unitario' => $this->preco_unitario,
         ]);
     
         return $dataProvider;
     }
     
}
