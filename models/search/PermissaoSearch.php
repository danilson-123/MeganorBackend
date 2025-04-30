<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Permissao;

/**
 * PermissaoSearch represents the model behind the search form of `app\models\Permissao`.
 */
class PermissaoSearch extends Permissao
{
    public $filtro_geral; 
    public $nome_funcionario;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_permissao', 'id_funcionario'], 'integer'],
            [['descricao', 'filtro_geral', 'nome_funcionario'], 'safe'],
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
        $query = Permissao::find()->joinWith('funcionario');
    
        // SECRETÁRIO vê apenas as suas permissões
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
            'permissao.id_permissao' => $this->id_permissao,
            'permissao.id_funcionario' => $this->id_funcionario,
        ]);
    
        if ($this->filtro_geral) {
            switch ($this->filtro_geral) {
                case 'atribuidas':
                    $query->andWhere(['IS NOT', 'id_funcionario', null]);
                    break;
                case 'livres':
                    $query->andWhere(['id_funcionario' => null]);
                    break;
                case 'gerir_produtos':
                    $query->andWhere(['like', 'descricao', 'Gerir Produtos']);
                    break;
                case 'gerir_encomendas':
                    $query->andWhere(['like', 'descricao', 'Gerir Encomendas']);
                    break;
                case 'ultimos_7':
                    $query->andWhere(['>=', 'created_at', date('Y-m-d', strtotime('-7 days'))]);
                    break;
                case 'ultimos_30':
                    $query->andWhere(['>=', 'created_at', date('Y-m-d', strtotime('-30 days'))]);
                    break;
            }
        }

        $query->andFilterWhere(['like', 'permissao.descricao', $this->descricao])
        ->andFilterWhere(['like', 'funcionario.nome', $this->nome_funcionario]);
    
        return $dataProvider;
    }
    
}
