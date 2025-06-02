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
    public $filtro_geral;
    public $excludeFuncionario;
    public $nome_cliente;
public $nome_funcionario;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_notificacao', 'lida', 'id_cliente', 'id_funcionario'], 'integer'],
            [['titulo', 'mensagem', 'tipo', 'data_envio', 'filtro_geral'], 'safe'],
            [['nome_cliente', 'nome_funcionario'], 'safe'],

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
 * Cria o data provider com a query ajustada com joins, filtros e validações.
 *
 * @param array $params Parâmetros vindos da request (GET/POST).
 * @param string|null $formName Nome do formulário para carregamento de dados.
 * @return ActiveDataProvider
 */
public function search($params, $formName = null)
{
    $query = Notificacao::find()
        ->joinWith(['cliente c', 'funcionario f']); // joins para filtros de nome

    $user = Yii::$app->user->identity;

    // SEGURANÇA: Filtra sempre por cliente logado
if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
    $query->andWhere(['notificacao.id_cliente' => $user->id])
        ->andWhere(['NOT IN', 'notificacao.id_notificacao',
            (new \yii\db\Query())
                ->select('id_notificacao')
                ->from('notificacao_oculta_cliente')
                ->where(['id_cliente' => $user->id])
        ]);
}


    // SEGURANÇA: Filtra sempre por funcionário logado (exibe notificações destinadas a ele)
    if (in_array($user->perfil, ['gerente', 'secretario'])) {
        $query->andWhere(['notificacao.id_funcionario' => $user->id]);
    }

    // Carrega parâmetros (GET ou POST)
    $this->load($params, $formName);

    // Validação falhou? Retorna tudo que já foi filtrado acima
    if (!$this->validate()) {
        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 10],
            'sort' => ['defaultOrder' => ['data_envio' => SORT_DESC]],
        ]);
    }

    // Filtros adicionais diretos
    $query->andFilterWhere([
        'notificacao.id_notificacao' => $this->id_notificacao,
        'notificacao.lida' => $this->lida,
        'notificacao.id_cliente' => $this->id_cliente,
        'notificacao.data_envio' => $this->data_envio,
    ]);

    // Filtros por texto
    $query->andFilterWhere(['like', 'notificacao.titulo', $this->titulo])
        ->andFilterWhere(['like', 'notificacao.mensagem', $this->mensagem])
        ->andFilterWhere(['like', 'notificacao.tipo', $this->tipo])
        ->andFilterWhere(['like', 'c.nome', $this->nome_cliente])
        ->andFilterWhere(['like', 'f.nome', $this->nome_funcionario]);

    // Filtros por "filtro_geral"
    if (!empty($this->filtro_geral)) {
        switch ($this->filtro_geral) {
            case 'lidas':
                $query->andWhere(['notificacao.lida' => 1]);
                break;
            case 'nao_lidas':
                $query->andWhere(['notificacao.lida' => 0]);
                break;
            case 'hoje':
                $query->andWhere(['between', 'notificacao.data_envio', date('Y-m-d 00:00:00'), date('Y-m-d 23:59:59')]);
                break;
            case 'ultimos_7':
                $query->andWhere(['>=', 'notificacao.data_envio', date('Y-m-d', strtotime('-7 days'))]);
                break;
            case 'ultimos_30':
                $query->andWhere(['>=', 'notificacao.data_envio', date('Y-m-d', strtotime('-30 days'))]);
                break;
            default:
                // tipos: promocao, encomenda, sistema, mensagem
                $query->andWhere(['notificacao.tipo' => $this->filtro_geral]);
                break;
        }
    }

    // Retorna o provider final
    return new ActiveDataProvider([
        'query' => $query,
        'pagination' => ['pageSize' => 10],
        'sort' => ['defaultOrder' => ['data_envio' => SORT_DESC]],
    ]);
}

    
}
