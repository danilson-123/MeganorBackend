<?php

namespace app\modules\api\controllers;

use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\models\Carrinho;

class CarrinhoController extends Controller
{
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
     * Retorna o carrinho do cliente autenticado com itens.
     */
    public function actionIndex()
    {
        $clienteId = \Yii::$app->user->identity->id;

        $carrinho = Carrinho::find()
            ->where(['id_cliente' => $clienteId])
            ->with(['itemcarrinhos.variacao.produto'])
            ->one();

        if (!$carrinho) {
            throw new NotFoundHttpException('Carrinho não encontrado para este cliente.');
        }

        return $carrinho;
    }
}
