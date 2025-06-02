<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Itemcarrinho;

/**
 * ItemcarrinhoSearch represents the model behind the search form of `app\models\Itemcarrinho`.
 */
class ItemcarrinhoSearch extends Itemcarrinho
{
    public $quantidade_min;
    public $quantidade_max;
    public $disponivel; // substituto de estoque_baixo
    public $cliente_nome; 
    public $filtroGeral;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_item', 'id_carrinho', 'id_variacao', 'quantidade'], 'integer'],
            [['quantidade_min', 'quantidade_max'], 'integer'],
            [['cliente_nome'], 'safe'],
            [['disponivel'], 'boolean'], // adaptado para booleano
            [['filtroGeral'], 'safe'],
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
        $query = Itemcarrinho::find()
            ->joinWith(['carrinho.cliente', 'variacao.produto']);

        // Restrições para cliente logado
        if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
     $carrinho = \app\models\Carrinho::findOne(['id_cliente' => Yii::$app->user->identity->id]);
     $query->andWhere(['id_carrinho' => $carrinho ? $carrinho->id_carrinho : null]);
     }


        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'itemcarrinho.id_item' => $this->id_item,
            'itemcarrinho.id_carrinho' => $this->id_carrinho,
            'itemcarrinho.id_variacao' => $this->id_variacao,
            'itemcarrinho.quantidade' => $this->quantidade,
        ]);

        // Filtros baseados no dropdown "filtroGeral"
        switch ($this->filtroGeral) {
            case 'disponivel_sim':
                $query->joinWith('variacao.produto p');
                $query->andWhere(['p.disponivel' => true]); // Disponível = sim
                break;

            case 'disponivel_nao':
                $query->joinWith('variacao.produto p');
                $query->andWhere(['p.disponivel' => false]); // Disponível = não
                break;

            case 'poucos_itens':
                $query->andWhere(['<', 'itemcarrinho.quantidade', 10]);
                break;

            case 'muitos_itens':
                $query->andWhere(['>=', 'itemcarrinho.quantidade', 10]);
                break;
        }

        // Filtrar por nome do cliente se for secretário ou gerente
        if (in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            if ($this->cliente_nome) {
                $query->joinWith(['carrinho.cliente cl']);
                $query->andWhere(['like', 'cl.nome', $this->cliente_nome]);
            }
        } else {
            // Se for cliente, restringir pelo seu próprio id
            $query->andWhere(['carrinho.id_cliente' => Yii::$app->user->identity->id]);
        }

        return $dataProvider;
    }

}
