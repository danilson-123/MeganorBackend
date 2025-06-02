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
    public $quantidade_min;
    public $quantidade_max;
    public $preco_min;
    public $preco_max;
    public $disponivel; // substituindo estoque_baixo
    public $cliente_nome;
    public $id_cliente;
    public $filtroGeral;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_item', 'id_pedido', 'id_variacao', 'quantidade'], 'integer'],
            [['preco_unitario', 'preco_min', 'preco_max'], 'number'],
            [['quantidade_min', 'quantidade_max'], 'integer'],
            [['cliente_nome', 'filtroGeral'], 'safe'],
            [['disponivel'], 'boolean'], // substituído estoque_baixo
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
        $query = Itempedido::find()
            ->joinWith(['pedido.cliente', 'variacao.produto'])
            ->with(['pedido', 'variacao']);

         // Restringir para clientes: só ver itens dos seus pedidos
         if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
           $query->joinWith('pedido p')->andWhere(['p.id_cliente' => Yii::$app->user->identity->id]);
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

        if ($this->cliente_nome) {
            $query->joinWith(['pedido.cliente cl']);
            $query->andWhere(['like', 'cl.nome', $this->cliente_nome]);
        }

        switch ($this->filtroGeral) {
            case 'disponivel':
                $query->andWhere(['>', 'produto.disponivel', 0]); // substituído stock > 5
                break;
            case 'indisponivel':
                $query->andWhere(['<=', 'produto.disponivel', 0]); // substituído stock <= 5
                break;
            case 'poucos_itens':
                $query->andWhere(['<=', 'itempedido.quantidade', 5]);
                break;
            case 'muitos_itens':
                $query->andWhere(['>', 'itempedido.quantidade', 5]);
                break;
            case 'preco_baixo':
                $query->andWhere(['<=', 'itempedido.preco_unitario', 10]);
                break;
            case 'preco_alto':
                $query->andWhere(['>', 'itempedido.preco_unitario', 10]);
                break;
            default:
                // Sem filtro adicional
                break;
        }

        return $dataProvider;
    }

}
