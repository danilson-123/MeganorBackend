<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Notificacao;

/**
 * NotificacaoSearch represents the model behind the search form of `app\models\Notificacao`.
 */
class NotificacaoSearch extends Notificacao
{
    public $excludeFuncionario;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_notificacao', 'lida', 'id_cliente', 'id_funcionario'], 'integer'],
            [['titulo', 'mensagem', 'tipo', 'data_envio'], 'safe'],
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
        $query = Notificacao::find();
    
        // Restrição: cliente só vê suas notificações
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
        if (!empty($this->excludeFuncionario)) {
            $query->andWhere(['<>', 'id_funcionario', $this->excludeFuncionario]);
        }        
    
        $query->andFilterWhere([
            'id_notificacao' => $this->id_notificacao,
            'data_envio' => $this->data_envio,
            'lida' => $this->lida,
            'id_cliente' => $this->id_cliente,
            'id_funcionario' => $this->id_funcionario,
        ]);
    
        $query->andFilterWhere(['like', 'titulo', $this->titulo])
              ->andFilterWhere(['like', 'mensagem', $this->mensagem])
              ->andFilterWhere(['like', 'tipo', $this->tipo]);
    
        return $dataProvider;
    }
    
}
