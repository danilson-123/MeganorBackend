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

        // Suporte a autenticação via token, exceto para o GET anônimo
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'options'],
        ];

        // Define o retorno como JSON
        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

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

        // Carrinho de visitante não logado
        if (\Yii::$app->user->isGuest && $idTemp) {
            $carrinho = Carrinho::find()
                ->where(['id_temp' => $idTemp])
                ->with(['itemcarrinhos.variacao.produto'])
                ->one();

            if ($carrinho) {
                return $carrinho;
            }
        }

        // Carrinho de cliente autenticado
        if (!\Yii::$app->user->isGuest) {
            $clienteId = \Yii::$app->user->identity->id;

            $carrinho = Carrinho::find()
                ->where(['id_cliente' => $clienteId])
                ->with(['itemcarrinhos.variacao.produto'])
                ->one();

            if ($carrinho) {
                return $carrinho;
            }
        }

        // Carrinho vazio
        return [
            'itens' => [],
            'total' => 0,
            'totalComIva' => 0,
            'taxaEnvio' => 0,
            'totalFinal' => 0,
        ];
    }
}
