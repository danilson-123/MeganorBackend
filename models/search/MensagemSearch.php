<?php

namespace app\models\search;
use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Mensagem;

/**
 * MensagemSearch represents the model behind the search form of `app\models\Mensagem`.
 */
class MensagemSearch extends Mensagem
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_mensagem', 'id_cliente', 'respondido'], 'integer'],
            [['assunto', 'conteudo', 'data_envio'], 'safe'],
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
        $query = Mensagem::find();
    
        // Restrição para clientes: só veem suas mensagens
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
    
        $query->andFilterWhere([
            'id_mensagem' => $this->id_mensagem,
            'id_cliente' => $this->id_cliente,
            'data_envio' => $this->data_envio,
            'respondido' => $this->respondido,
        ]);
    
        $query->andFilterWhere(['like', 'assunto', $this->assunto])
              ->andFilterWhere(['like', 'conteudo', $this->conteudo]);
    
        return $dataProvider;
    }
    
}
