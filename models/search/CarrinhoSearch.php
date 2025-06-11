<?php

namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Carrinho;

/**
 * CarrinhoSearch represents the model behind the search form of `app\models\Carrinho`.
 */
class CarrinhoSearch extends Carrinho
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_carrinho', 'id_cliente'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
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
        $query = Carrinho::find()
        ->with(['cliente', 'itemcarrinhos.variacao.produto']); // Relações carregadas
    
        // Restrição para clientes: só vêem os próprios carrinhos
     if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
     $query->andWhere(['id_cliente' => Yii::$app->user->identity->id]);

        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        // Filtros padrão
        $query->andFilterWhere([
            'id_carrinho' => $this->id_carrinho,
            'id_cliente' => $this->id_cliente,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    
        return $dataProvider;
    }
    
}
