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
use yii\filters\auth\CompositeAuth;

class ItemcarrinhoController extends ActiveController
{
    public $modelClass = Itemcarrinho::class;

   public function behaviors()
{
    $behaviors = parent::behaviors();

    $behaviors['authenticator'] = [
        'class' => CompositeAuth::class,
        'authMethods' => [
            HttpBearerAuth::class, // Suporta token JWT
            // Visitantes sem token passam por 'checkAccess'
        ],
        'optional' => ['create', 'update', 'delete'], // permite chamadas anônimas nessas ações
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
    if ($user && in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
        if ($model && $model->carrinho && $model->carrinho->id_cliente !== $user->getIdCliente()) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
        }
    }
    // Visitante com id_temp
    elseif (!$user && $idTemp) {
        if ($model && $model->carrinho && $model->carrinho->id_temp !== $idTemp) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
        }
    }
    // Sem autenticação nem id_temp
    else {
        throw new ForbiddenHttpException('Acesso negado.');
    }
}

    public function actions()
    {
        $actions = parent::actions();

        // Customiza a ação de update
        $actions['update']['findModel'] = function ($id, $action) {
            $model = Itemcarrinho::find()->with('carrinho')->where(['id_item' => $id])->one();

            if (!$model) {
                throw new NotFoundHttpException("Item não encontrado.");
            }

            $this->checkAccess($action->id, $model);

            return $model;
        };

        // Customiza a ação de delete
        $actions['delete']['findModel'] = function ($id, $action) {
            $model = Itemcarrinho::find()->with('carrinho')->where(['id_item' => $id])->one();

            if (!$model) {
                throw new NotFoundHttpException("Item não encontrado.");
            }

            $this->checkAccess($action->id, $model);

            return $model;
        };

        return $actions;
    }
}
