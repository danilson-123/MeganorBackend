<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\auth\HttpBearerAuth;
use yii\web\Response;
use app\models\Banner;

class BannerController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Formato de resposta JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        // Permitir acesso público ao index, proteger outras ações com token
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index'], // action index é pública
        ];

        return $behaviors;
    }

    public function actionIndex()
    {
        return new ActiveDataProvider([
            'query' => Banner::find()
                ->where(['ativo' => 1])
                ->orderBy(['ordem' => SORT_ASC]),
            'pagination' => false,
        ]);
    }
}
