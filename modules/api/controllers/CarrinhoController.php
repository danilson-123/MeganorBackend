<?php

namespace app\modules\api\controllers;

use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\ContentNegotiator;
use yii\web\Response;
use yii\rest\OptionsAction;
use app\models\Carrinho;

class CarrinhoController extends Controller
{
  public function behaviors()
{
    $behaviors = parent::behaviors();

    // Forçar sempre JSON
    $behaviors['contentNegotiator'] = [
        'class'   => ContentNegotiator::class,
        'formats' => [
            'application/json' => Response::FORMAT_JSON,
        ],
    ];

    // Autenticação via Bearer, mas opcional para index e options
    $auth = [
        'class'    => HttpBearerAuth::class,
        // 'optional' permite tentar ler o token em index, mas sem obrigar
        'optional' => ['index', 'options'],
    ];
    // substitua o behavior antigo (que usava 'except' => ['index', 'options'])
    $behaviors['authenticator'] = $auth;

    return $behaviors;
}

    /**
     * Permite o método OPTIONS (necessário para CORS)
     */
    public function actions()
    {
        return [
            'options' => [
                'class' => OptionsAction::class,
            ],
        ];
    }

    /**
     * Retorna o carrinho do cliente autenticado ou anônimo com itens.
     */
    public function actionIndex()
{
    $idTemp = \Yii::$app->request->headers->get('X-TEMP-ID');

    // Prioridade para o carrinho temporário (não autenticado)
    if ($idTemp) {
        $carrinho = \app\models\Carrinho::find()
            ->where(['id_temp' => $idTemp])
            ->with(['itemcarrinhos.variacao.produto'])
            ->one();

        if ($carrinho) {
            return $carrinho;
        }
    }

    // Se não tiver carrinho temporário e usuário estiver logado, busca o carrinho do usuário autenticado
    if (!\Yii::$app->user->isGuest) {
        $clienteId = \Yii::$app->user->identity->id;

        $carrinho = \app\models\Carrinho::find()
            ->where(['id_cliente' => $clienteId])
            ->with(['itemcarrinhos.variacao.produto'])
            ->one();

        if ($carrinho) {
            return $carrinho;
        }
    }

    return [
        'itens' => [],
        'total' => 0,
        'totalComIva' => 0,
        'taxaEnvio' => 0,
        'totalFinal' => 0,
    ];
}

}
