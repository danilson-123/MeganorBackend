<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use yii\data\ActiveDataProvider;
use app\models\Avaliacao;

class AvaliacaoController extends ActiveController
{
    public $modelClass = Avaliacao::class;

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        $behaviors['access'] = [
            'class' => \yii\filters\AccessControl::class,
            'rules' => [
                [
                    'allow' => true,
                    'roles' => ['cliente'],
                ],
            ],
        ];

        return $behaviors;
    }

    protected function verbs()
    {
        return [
            'index' => ['GET', 'HEAD'],
            'view' => ['GET', 'HEAD'],
            'create' => ['POST'],
            'update' => ['PUT', 'PATCH'],
            'delete' => ['DELETE'],
        ];
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['delete'], $actions['update'], $actions['create']);
        return $actions;
    }

    public function actionIndex()
    {
        return new ActiveDataProvider([
            'query' => Avaliacao::find()
                ->where(['id_cliente' => Yii::$app->user->id])
                ->orderBy(['data_avaliacao' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
        ]);
    }

    public function actionView($id)
    {
        $avaliacao = Avaliacao::findOne([
            'id_avaliacao' => $id,
            'id_cliente' => Yii::$app->user->id,
        ]);

        if (!$avaliacao) {
            throw new ForbiddenHttpException('Você não tem acesso a esta avaliação.');
        }

        return $avaliacao;
    }
public function actionCreate()
{
    $model = new Avaliacao();

    // JSON para campos normais
    $model->load(Yii::$app->request->bodyParams, '');

    // Verificação de permissão
    /** @var \app\models\User $identity */
    $identity = Yii::$app->user->identity;

    if ($identity->perfil !== 'cliente') {
        throw new \yii\web\ForbiddenHttpException('Apenas clientes podem enviar avaliações.');
    }

    $model->id_cliente = $identity->getRealId();
    $model->data_avaliacao = date('Y-m-d');

    //CAPTURA DO FICHEIRO
    $model->uploadFicheiro = \yii\web\UploadedFile::getInstanceByName('uploadFicheiro');

    if ($model->uploadFicheiro && $model->validate()) {
        $webpPath = $model->saveWebpImage($model->uploadFicheiro);
        if ($webpPath) {
            $model->imagem = $webpPath;
        }
    }

    if (!$model->validate()) {
        Yii::$app->response->statusCode = 422;
        return ['errors' => $model->errors];
    }

    if ($model->save(false)) {
        Yii::$app->response->statusCode = 201;
        return $model;
    }

    Yii::$app->response->statusCode = 500;
    return ['errors' => 'Erro interno ao salvar avaliação.'];
}



    public function actionUpdate($id)
    {
        $model = Avaliacao::findOne([
            'id_avaliacao' => $id,
            'id_cliente' => Yii::$app->user->id,
        ]);

        if (!$model) {
            throw new ForbiddenHttpException('Você não tem permissão para atualizar esta avaliação.');
        }

        $model->load(Yii::$app->request->bodyParams, '');

        //Reforça id_cliente (evita manipulação via API)
        $model->setAttributes([
            'id_cliente' => Yii::$app->user->id,
        ], false);

        if (!$model->validate()) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => $model->errors];
        }

        if ($model->save(false)) {
            return $model;
        }

        Yii::$app->response->statusCode = 500;
        return ['errors' => 'Erro ao atualizar avaliação.'];
    }

    public function actionDelete($id)
    {
        $model = Avaliacao::findOne([
            'id_avaliacao' => $id,
            'id_cliente' => Yii::$app->user->id,
        ]);

        if (!$model) {
            throw new ForbiddenHttpException('Você não pode apagar esta avaliação.');
        }

        if (!$model->delete()) {
            Yii::$app->response->statusCode = 422;
            return ['errors' => $model->errors];
        }

        Yii::$app->response->statusCode = 204;
        return null;
    }
}
