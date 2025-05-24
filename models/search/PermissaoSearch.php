<?php

namespace app\models\search;

use yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Permissao;
use app\models\Funcionario;
use yii\helpers\ArrayHelper;

class PermissaoSearch extends Permissao
{
    public $id_funcionario;
    public $descricao;

    public function rules()
    {
        return [
            [['id_funcionario'], 'integer'],
            [['descricao'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = Permissao::find()->alias('p')->joinWith('funcionario f');

        // Secretário só vê as suas permissões
        if (Yii::$app->user->identity->perfil === 'secretario') {
            $query->andWhere(['p.id_funcionario' => Yii::$app->user->identity->id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['p.id_funcionario' => $this->id_funcionario])
              ->andFilterWhere(['p.descricao' => $this->descricao]);

        return $dataProvider;
    }

    public static function permissoesExistentes()
    {
        return ArrayHelper::map(
            Permissao::find()->select('descricao')->distinct()->all(),
            'descricao',
            function ($item) {
                return Permissao::getTiposDisponiveis()[$item->descricao] ?? $item->descricao;
            }
        );
    }

    public static function funcionariosComPermissao()
    {
        return ArrayHelper::map(
            Funcionario::find()
                ->innerJoinWith('permissaos')
                ->distinct()
                ->orderBy('nome')
                ->all(),
            'id_funcionario',
            'nome'
        );
    }
}
