<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\ContentNegotiator;
use yii\web\Response;
use app\models\Itemcarrinho;

class ItemcarrinhoController extends ActiveController
{
    public $modelClass = Itemcarrinho::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['update', 'delete'], // Permite visitantes para essas ações
        ];

        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }

    /**
     * Permite acesso baseado no cliente logado ou visitante com id_temp
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        $user = Yii::$app->user->identity;
        $idTemp = Yii::$app->request->headers->get('X-TEMP-ID');

        // Cliente autenticado
        if ($user && $user->perfil === 'cliente') {
            if ($model && $model->carrinho->id_cliente !== $user->id) {
                throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
            }
        }
        // Visitante com id_temp
        elseif (!$user && $idTemp) {
            if ($model && $model->carrinho->id_temp !== $idTemp) {
                throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
            }
        }
        // Nem cliente nem visitante com id_temp
        else {
            throw new ForbiddenHttpException('Acesso negado.');
        }
    }

    public function actions()
    {
        $actions = parent::actions();

        // Customiza a ação de update
        $actions['update']['findModel'] = function ($id, $action) {
            $model = Itemcarrinho::findOne($id);

            if (!$model) {
                throw new NotFoundHttpException("Item não encontrado.");
            }

            $this->checkAccess($action->id, $model);

            return $model;
        };

        // Customiza a ação de delete
        $actions['delete']['findModel'] = function ($id, $action) {
            $model = Itemcarrinho::findOne($id);

            if (!$model) {
                throw new NotFoundHttpException("Item não encontrado.");
            }

            $this->checkAccess($action->id, $model);

            return $model;
        };

        return $actions;
    }
}
