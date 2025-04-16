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

        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->andWhere(['carrinho.id_cliente' => Yii::$app->user->identity->id]);
        }
        

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_item' => $this->id_item,
            'id_carrinho' => $this->id_carrinho,
            'id_variacao' => $this->id_variacao,
            'quantidade' => $this->quantidade,
        ]);

        return $dataProvider;
    }
}
