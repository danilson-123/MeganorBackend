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
use app\components\Auditoria;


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
                    'roles' => ['@'],
                    'matchCallback' => function () {
                        $user = Yii::$app->user->identity;
                        $funcionario = \app\models\Funcionario::find()
                            ->with('permissaos')
                            ->where(['id_funcionario' => $user->id])
                            ->one();

                        $action = Yii::$app->controller->action->id;

                        if ($user->perfil === 'gerente') return true;

                        if ($user->perfil === 'secretario') {
                            if ($action === 'create') {
                                return $funcionario->temPermissao(\app\models\Permissao::METODOENVIO_CRIAR);
                            }

                            if ($action === 'update') {
                                return $funcionario->temPermissao(\app\models\Permissao::METODOENVIO_ATUALIZAR);
                            }

                            if (in_array($action, ['index', 'view'])) {
                                return true;
                            }
                        }

                        return false;
                    }
                ]
            ],
        ],
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => ['delete' => ['POST']],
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
    $usuario = \app\models\Funcionario::find()
        ->with('permissaos')
        ->where(['id_funcionario' => Yii::$app->user->identity->id])
        ->one();

    $temPermissao = $usuario && $usuario->temPermissao(\app\models\Permissao::METODOENVIO_CRIAR);

    if ($usuario->perfil !== 'gerente' && !$temPermissao) {
        throw new ForbiddenHttpException('Você não tem permissão para criar métodos de envio.');
    }

    $model = new Metodoenvio();

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        \app\components\Auditoria::registrar('Criação de método de envio', 'ID: ' . $model->id_envio);
        return $this->redirect(['view', 'id' => $model->id_envio]);
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }

    return $this->render('create', ['model' => $model]);
}

public function actionUpdate($id)
{
    $usuario = \app\models\Funcionario::find()
        ->with('permissaos')
        ->where(['id_funcionario' => Yii::$app->user->identity->id])
        ->one();

    $temPermissao = $usuario && $usuario->temPermissao(\app\models\Permissao::METODOENVIO_ATUALIZAR);

    if ($usuario->perfil !== 'gerente' && !$temPermissao) {
        throw new ForbiddenHttpException('Você não tem permissão para atualizar métodos de envio.');
    }

    $model = $this->findModel($id);

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        \app\components\Auditoria::registrar('Atualização de método de envio', 'ID: ' . $model->id_envio);
        return $this->redirect(['view', 'id' => $model->id_envio]);
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }

    return $this->render('update', ['model' => $model]);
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
