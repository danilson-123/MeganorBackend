<?php

namespace app\controllers;

use Yii;
use app\models\Metodoenvio;
use app\models\search\MetodoenvioSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;

class MetodoenvioController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['gerente'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new MetodoenvioSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with('pedidos');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem criar métodos de envio.');
        }

        $model = new Metodoenvio();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Criação de metodo de envio', 'ID: ' . $model->id_envio);
            return $this->redirect(['view', 'id' => $model->id_envio]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }


        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem atualizar métodos de envio.');
        }

        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Atualização de metodo de envio', 'ID: ' . $model->id_envio);
            return $this->redirect(['view', 'id' => $model->id_envio]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem apagar métodos de envio.');
        }

        $model = $this->findModel($id);
       
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }else {
            Auditoria::registrar('Remoção de metodo de envio', 'ID: ' . $model->id_envio);
        }
        return $this->redirect(['index']);
    }

    protected function findModel($id)
{
    $model = Metodoenvio::find()
    ->with('pedidos')
    ->where(['id_envio' => $id])
    ->one();

    if ($model === null) {
        throw new NotFoundHttpException('O método de envio solicitado não foi encontrado.');
    }

    // Clientes nunca podem alterar nada – proteção redundante
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        Yii::$app->controller->action->id !== 'view' &&
        Yii::$app->controller->action->id !== 'index') {
        throw new ForbiddenHttpException('Você não tem permissão para acessar esta página.');
    }

    return $model;
}

}
