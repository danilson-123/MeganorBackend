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
    public $filtroGeral;
    public $nome_funcionario;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_log', 'id_funcionario'], 'integer'],
            [['entidade', 'descricao', 'data'], 'safe'],
            [['nome_funcionario', 'filtroGeral'], 'safe'],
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
    
            if ($this->filtroGeral) {
                switch ($this->filtroGeral) {
                    case 'entidade_produto':
                        $query->andWhere(['like', 'entidade', 'produto']);
                        break;
                    case 'entidade_cliente':
                        $query->andWhere(['like', 'entidade', 'cliente']);
                        break;
                    case 'descricao_stock':
                        $query->andWhere(['like', 'descricao', 'stock']);
                        break;
                    case 'descricao_estado':
                        $query->andWhere(['like', 'descricao', 'estado']);
                        break;
                        case 'hoje':
                            $hojeInicio = date('Y-m-d 00:00:00');
                            $hojeFim = date('Y-m-d 23:59:59');
                            $query->andWhere(['between', 'data', $hojeInicio, $hojeFim]);
                            break;
            }
       }
    
        return $dataProvider;
     }
    
}
    

