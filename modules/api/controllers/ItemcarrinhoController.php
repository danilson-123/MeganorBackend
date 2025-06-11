<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\models\Itemcarrinho;

class ItemcarrinhoController extends ActiveController
{
    public $modelClass = Itemcarrinho::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * Verifica se o item pertence ao cliente autenticado
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        $user = Yii::$app->user->identity;

        if ($user->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes têm acesso a esta operação.');
        }

        if ($model && $model->carrinho->id_cliente !== $user->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
        }
    }


    /**
     * Apenas atualização de quantidade
     */
   public function actions()
{
    $actions = parent::actions();

    // Customiza apenas a ação de update
    $actions['update']['findModel'] = function ($id, $action) {
        $model = Itemcarrinho::findOne($id);

        if (!$model) {
            throw new \yii\web\NotFoundHttpException("Item não encontrado.");
        }

        $this->checkAccess($action->id, $model);

        return $model;
    };

    return $actions;
}

}
