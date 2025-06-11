<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Cliente;
use yii\db\Expression;

/**
 * ClienteSearch represents the model behind the search form of `app\models\Cliente`.
 */
class ClienteSearch extends Cliente
{
    public $filtroAvancado; // dropdown principal
    public $data_registo_inicio;
    public $data_registo_fim;
    public $ultimo_acesso_inicio;
    public $ultimo_acesso_fim;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cliente', 'ativo'], 'integer'],
            [['nome', 'email', 'senha', 'telefone', 'data_registo', 'ultimo_acesso'], 'safe'],
            [['filtroAvancado', 'data_registo_inicio', 'data_registo_fim', 'ultimo_acesso_inicio', 'ultimo_acesso_fim'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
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
        $query = Cliente::find()
            ->with([
                'avaliacaos',
                'carrinhos',
                'enderecos',
                'mensagems',
                'notificacaos',
                'pedidos'
            ]);

        // Se for cliente, restringe à própria conta
if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $query->andWhere(['id_cliente' => Yii::$app->user->identity->id]);
        }

        $dataProvider = new ActiveDataProvider([
    'query' => $query,
    'pagination' => [
        'pageSize' => 10,
    ],
    'sort' => [
        'defaultOrder' => ['id_cliente' => SORT_DESC], // <-- ordena do mais recente para o mais antigo
    ],
]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filtros de campo básico
        $query->andFilterWhere([
            'id_cliente' => $this->id_cliente,
            'ativo' => $this->ativo,
        ]);

        $query->andFilterWhere([
            'id_cliente' => $this->id_cliente,
            'data_registo' => $this->data_registo,
            'ativo' => $this->ativo,
            'ultimo_acesso' => $this->ultimo_acesso,
        ]);

        $query->andFilterWhere(['like', 'nome', $this->nome])
            ->andFilterWhere(['like', 'email', $this->email])
            ->andFilterWhere(['like', 'senha', $this->senha])
            ->andFilterWhere(['like', 'telefone', $this->telefone]);

        //Filtro por intervalo de Data de Registo
        if ($this->data_registo_inicio && $this->data_registo_fim) {
            $query->andFilterWhere(['between', 'data_registo', $this->data_registo_inicio, $this->data_registo_fim]);
        }

        // Filtro por intervalo de Último Acesso
        if ($this->ultimo_acesso_inicio && $this->ultimo_acesso_fim) {
            $query->andFilterWhere(['between', 'ultimo_acesso', $this->ultimo_acesso_inicio, $this->ultimo_acesso_fim]);
        }

        //Filtros especiais vindos do dropdown "filtroAvancado"
        switch ($this->filtroAvancado) {
            case 'ativos':
                $query->andWhere(['ativo' => 1]);
                break;
            case 'inativos':
                $query->andWhere(['ativo' => 0]);
                break;
            case 'mais_compras':
                $subQuery = (new \yii\db\Query())
                    ->select(['COUNT(*)'])
                    ->from('pedido')
                    ->where('pedido.id_cliente = cliente.id_cliente');

                $query->andWhere(['>=', new Expression("({$subQuery->createCommand()->getRawSql()})"), 2]);
                break;
            case 'enviaram_mensagem':
                $query->andWhere(['exists', (new \yii\db\Query())
                    ->from('mensagem')
                    ->where('mensagem.id_cliente = cliente.id_cliente')
                ]);
                break;
        }

        return $dataProvider;
    }
}
