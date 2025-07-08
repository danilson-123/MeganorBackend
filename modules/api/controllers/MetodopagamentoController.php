<?php

namespace app\modules\api\controllers;

use yii\rest\ActiveController;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\web\Response;
use Yii;

class MetodopagamentoController extends ActiveController
{
    public $modelClass = 'app\models\Metodopagamento';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // ✅ Autenticação JWT obrigatória, mas libera index e OPTIONS
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'options'],
        ];

        // ✅ CORS para o frontend React
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:3000'], // Ajusta domínio produção
                'Access-Control-Request-Method' => ['GET', 'OPTIONS'],
                'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type'],
                'Access-Control-Allow-Credentials' => true,
            ],
        ];

        // ✅ Sempre retorna JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    /**
     * Personaliza as ações REST
     */
    public function actions()
    {
        $actions = parent::actions();

        // ✅ O index só lista métodos ATIVOS
        $actions['index']['prepareDataProvider'] = function () {
            return new ActiveDataProvider([
                'query' => $this->modelClass::find()->where(['ativo' => 1]),
                'pagination' => false,
            ]);
        };

        // Desativa create, update e delete via API (apenas backoffice faz)
        unset($actions['create'], $actions['update'], $actions['delete']);

        return $actions;
    }

    /**
     * OPTIONS para pré-flight do CORS
     */
    public function actionOptions($id = null)
    {
        Yii::$app->response->statusCode = 200;
    }
}
