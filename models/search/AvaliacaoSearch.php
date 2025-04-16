<?php

namespace app\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Avaliacao;

/**
 * AvaliacaoSearch represents the model behind the search form of `app\models\Avaliacao`.
 */
class AvaliacaoSearch extends Avaliacao
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_avaliacao', 'id_cliente', 'id_variacao', 'nota'], 'integer'],
            [['comentario', 'data_avaliacao'], 'safe'],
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
        $query = Avaliacao::find();
    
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
    
        // Filtros padrão
        $query->andFilterWhere([
            'id_avaliacao' => $this->id_avaliacao,
            'id_cliente' => $this->id_cliente,
            'id_variacao' => $this->id_variacao,
            'nota' => $this->nota,
            'data_avaliacao' => $this->data_avaliacao,
        ]);
    
        $query->andFilterWhere(['like', 'comentario', $this->comentario]);
    
        return $dataProvider;
    }
    
}
