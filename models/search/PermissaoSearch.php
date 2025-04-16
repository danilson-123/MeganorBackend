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
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_permissao', 'id_funcionario'], 'integer'],
            [['descricao'], 'safe'],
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
        $query = Permissao::find();
    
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
            'id_permissao' => $this->id_permissao,
            'id_funcionario' => $this->id_funcionario,
        ]);
    
        $query->andFilterWhere(['like', 'descricao', $this->descricao]);
    
        return $dataProvider;
    }
    
}
