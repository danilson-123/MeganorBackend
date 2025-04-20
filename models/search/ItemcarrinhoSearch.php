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
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_item', 'id_carrinho', 'id_variacao', 'quantidade'], 'integer'],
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
        $query = Itemcarrinho::find()->joinWith('carrinho');
    
        // Restrições para cliente logado
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->andWhere(['carrinho.id_cliente' => Yii::$app->user->identity->id]);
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
    
        return $dataProvider;
    }
    
}
