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
    public $nome_funcionario;
    public $filtroEntidade;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_log', 'id_funcionario'], 'integer'],
            [['entidade', 'descricao', 'data'], 'safe'],
            [['nome_funcionario', 'filtroEntidade'], 'safe'],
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
        $query = Logalteracoes::find()->joinWith('funcionario');
    
        // Se for secretário, restringe aos próprios logs
        if ($this->nome_funcionario) {
            $query->andWhere(['like', 'funcionario.nome', $this->nome_funcionario]);
        }        
    
          $dataProvider = new ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => ['id_log' => SORT_DESC], // <-- ordena do mais recente para o mais antigo
    ],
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
    
            if ($this->filtroEntidade) {
    switch ($this->filtroEntidade) {
        case 'sistema':
            $query->andWhere(['entidade' => 'Logs do Sistema']);
            break;
        case 'logistica':
            $query->andWhere(['entidade' => 'Logs de Logística']);
            break;
        case 'administrativa':
            $query->andWhere(['entidade' => 'administrativa']);
            break;
    }
}

    
        return $dataProvider;
     }
    
}
    

