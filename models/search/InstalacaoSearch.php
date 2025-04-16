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
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_instalacao', 'id_pedido', 'concluida'], 'integer'],
            [['data_agendada', 'status'], 'safe'],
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
        $query = Instalacao::find()->joinWith('pedido');
    
        // Se cliente, restringe aos próprios pedidos
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $query->andWhere(['pedido.id_cliente' => Yii::$app->user->identity->id]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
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
    
        $query->andFilterWhere(['like', 'status', $this->status]);
    
        return $dataProvider;
    }    
    
}
