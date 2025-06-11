<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\models\Pedido;

class PedidoController extends Controller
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

   public function actionIndex()
{
    if (Yii::$app->user->identity->perfil !== 'cliente') {
        throw new ForbiddenHttpException('Apenas clientes podem ver pedidos.');
    }

    $searchModel = new \app\models\search\PedidoSearch();
    $searchModel->id_cliente = Yii::$app->user->identity->id;

    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
    
    // Garante carregamento de relações se quiser que apareçam no JSON
    $dataProvider->query->with(['itempedidos.variacao.produto', 'metodo']);

    return $dataProvider;
}


    public function actionView($id)
    {
        $pedido = Pedido::find()
            ->where(['id_pedido' => $id, 'id_cliente' => Yii::$app->user->identity->id])
            ->with(['itempedidos.variacao.produto', 'metodo', 'endereco', 'envio'])
            ->one();

        if (!$pedido) {
            throw new NotFoundHttpException('Pedido não encontrado.');
        }

        return $pedido;
    }

    public function actionCriar()
    {
        throw new ForbiddenHttpException('Pedidos devem ser criados pela interface web interna.');
    }
}
