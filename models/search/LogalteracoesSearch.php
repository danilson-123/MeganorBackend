<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Logalteracoes;

/**
 * LogalteracoesSearch represents the model behind the search form of `app\models\Logalteracoes`.
 */
class LogalteracoesSearch extends Logalteracoes
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_log', 'id_funcionario'], 'integer'],
            [['entidade', 'descricao', 'data'], 'safe'],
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
        $query = Logalteracoes::find();
    
        // Se for secretário, restringe aos próprios logs
        if (Yii::$app->user->identity->perfil === 'secretario') {
            $query->andWhere(['id_funcionario' => Yii::$app->user->identity->id]);
        }
    
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'id_log' => $this->id_log,
            'data' => $this->data,
            'id_funcionario' => $this->id_funcionario,
        ]);
    
        $query->andFilterWhere(['like', 'entidade', $this->entidade])
            ->andFilterWhere(['like', 'descricao', $this->descricao]);
    
        return $dataProvider;
    }
    
}
