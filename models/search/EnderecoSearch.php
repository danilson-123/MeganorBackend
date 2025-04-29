<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Endereco;

/**
 * EnderecoSearch represents the model behind the search form of `app\models\Endereco`.
 */
class EnderecoSearch extends Endereco
{

    public $filtroAvancado;
    public $cliente_nome;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_endereco', 'id_cliente'], 'integer'],
            [['rua', 'cidade', 'codigo_postal', 'pais', 'cliente_nome', 'filtroAvancado'], 'safe'],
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
        $query = Endereco::find();
        $query->joinWith('cliente'); 
    
        // Filtra para cliente autenticado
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
            'id_endereco' => $this->id_endereco,
            'id_cliente' => $this->id_cliente,
        ]);
    
        $query->andFilterWhere(['like', 'rua', $this->rua])
            ->andFilterWhere(['like', 'cidade', $this->cidade])
            ->andFilterWhere(['like', 'codigo_postal', $this->codigo_postal])
            ->andFilterWhere(['like', 'pais', $this->pais]);

            if ($this->cliente_nome) {
                $query->andFilterWhere(['like', 'cliente.nome', $this->cliente_nome]);
             }

            //Filtro dropdown avançado
        if ($this->filtroAvancado) {
            switch ($this->filtroAvancado) {
                case 'portugal':
                    $query->andWhere(['pais' => 'Portugal']);
                    break;
                case 'espanha':
                    $query->andWhere(['pais' => 'Espanha']);
                    break;
                case 'franca':
                        $query->andWhere(['pais' => 'França']);
                    break;
                case 'outros':
                    $query->andWhere(['NOT IN', 'pais', ['Portugal', 'Espanha', 'França']]);
                    break;
            }
        }
    
        return $dataProvider;
    }
    
}
