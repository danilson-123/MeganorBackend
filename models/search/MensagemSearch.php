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
    public $filtroGeral;
    public $nome_cliente;
    public $assunto_search;
    public $data_inicio;
    public $data_fim;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_mensagem', 'id_cliente', 'respondido'], 'integer'],
            [['nome_cliente', 'assunto', 'conteudo', 'data_envio', 'filtroGeral', 'assunto_search', 'data_inicio', 'data_fim'], 'safe'],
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
        $query = Mensagem::find()->joinWith('cliente');

           // Restrição para clientes: só veem suas mensagens
         if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
        $query->andWhere(['mensagem.id_cliente' => Yii::$app->user->identity->id]);
         }

        
        if ($this->nome_cliente) {
            $query->andWhere(['like', 'cliente.nome', $this->nome_cliente]);
        }

        $dataProvider = new ActiveDataProvider([
    'query' => $query,
     'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => ['id_mensagem' => SORT_DESC], // <-- ordena do mais recente para o mais antigo
    ],
]);
    
        $this->load($params, $formName);
    
        if (!$this->validate()) {
            return $dataProvider;
        }
    
        $query->andFilterWhere([
            'mensagem.id_mensagem' => $this->id_mensagem,
            'mensagem.id_cliente' => $this->id_cliente,
            'mensagem.data_envio' => $this->data_envio,
            'mensagem.respondido' => $this->respondido,
        ]);        
    
        $query->andFilterWhere(['like', 'assunto', $this->assunto])
              ->andFilterWhere(['like', 'conteudo', $this->conteudo]);

              if ($this->assunto_search) {
                $query->andWhere(['like', 'assunto', $this->assunto_search]);
            }
    
            if ($this->data_inicio) {
                $query->andWhere(['>=', 'data_envio', $this->data_inicio]);
            }
    
            if ($this->data_fim) {
                $query->andWhere(['<=', 'data_envio', $this->data_fim]);
            }

            switch ($this->filtroGeral) {
                case 'respondidas':
                    $query->andWhere(['respondido' => 1]);
                    break;
                case 'nao_respondidas':
                    $query->andWhere(['respondido' => 0]);
                    break;
                case 'hoje':
                    $query->andWhere(['between', 'data_envio', date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]);
                    break;
                case 'ultimos_7_dias':
                    $query->andWhere(['>=', 'data_envio', date('Y-m-d', strtotime('-7 days'))]);
                    break;
                case 'este_mes':
                    $query->andWhere(['between', 'data_envio', date('Y-m-01'), date('Y-m-t')]);
                    break;
            }
    
        return $dataProvider;
    }
    
}
