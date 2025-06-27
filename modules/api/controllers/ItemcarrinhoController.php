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
            'optional' => ['create', 'update', 'delete'], // Permite chamadas anônimas nessas ações
        ];

        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        return $behaviors;
    }

    public function actionIndex()
{
    $searchModel = new ItemcarrinhoSearch();

    // Verificando o perfil e associando o carrinho do cliente
    if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
        $carrinho = \app\models\Carrinho::findOne(['id_cliente' => Yii::$app->user->identity->id]);
        if ($carrinho) {
            $searchModel->id_carrinho = $carrinho->id_carrinho;
        } else {
            // Carrinho não existe, retorna vazio
            $searchModel->id_carrinho = -1;
        }
    }

    $dataProvider = $searchModel->search($this->request->queryParams);
    $dataProvider->query->with(['carrinho', 'variacao.produto']);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}


    /**
     * Permite acesso baseado no cliente logado ou visitante com id_temp
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        $user = Yii::$app->user->identity;
        $idTemp = Yii::$app->request->headers->get('X-TEMP-ID');

        // Verifica se o cliente está autenticado e tem um dos perfis válidos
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

            // Chama a função de verificação de permissão
            $this->checkAccess($action->id, $model);

            return $model;
        };

        // Customiza a ação de delete
        $actions['delete']['findModel'] = function ($id, $action) {
            $model = Itemcarrinho::find()->with('carrinho')->where(['id_item' => $id])->one();

            if (!$model) {
                throw new NotFoundHttpException("Item não encontrado.");
            }

            // Chama a função de verificação de permissão
            $this->checkAccess($action->id, $model);

            return $model;
        };

        return $actions;
    }
}
