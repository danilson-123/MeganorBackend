<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpHttpException;
use app\models\Categoria;

class CategoriaController extends ActiveController
{
    public $modelClass = 'app\models\Categoria';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Resposta em JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        return $actions;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['index', 'view'])) {
            return;
        }

        throw new ForbiddenHttpException('Acesso negado à API de categorias.');
    }

  public function actionDisponiveis()
{
    return Categoria::find()
        ->innerJoinWith('produtos p')
        ->where(['p.disponivel' => true])
        ->groupBy('categoria.id_categoria')
        ->orderBy(['categoria.nome' => SORT_ASC])
        ->all();
}


}

