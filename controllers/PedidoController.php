<?php

namespace app\controllers;

use Yii;
use app\models\Pedido;
use app\models\search\PedidoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;

class PedidoController extends Controller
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
                        'actions' => ['index', 'view', 'create'],
                        'roles' => ['cliente'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['gerente'],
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
        $searchModel = new PedidoSearch();

        if (Yii::$app->user->identity->perfil === 'cliente') {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }

        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar este pedido.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Pedido();

        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem criar pedidos.');
        }

        $model->id_cliente = Yii::$app->user->identity->id;
        $model->data_pedido = date('Y-m-d');
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_pedido]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem atualizar pedidos.');
        }

        $model->updated_at = date('Y-m-d H:i:s');

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_pedido]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
{
    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Apenas secretários ou gerentes podem apagar pedidos.');
    }

    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}


    protected function findModel($id)
{
    $model = Pedido::findOne(['id_pedido' => $id]);

    if ($model === null) {
        throw new NotFoundHttpException('O pedido solicitado não existe.');
    }

    // Restringe acesso para clientes apenas aos seus próprios pedidos
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para visualizar este pedido.');
    }

    return $model;
}

}
