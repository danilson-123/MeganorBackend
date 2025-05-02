<?php

namespace app\controllers;

use Yii;
use app\models\Notificacao;
use app\models\search\NotificacaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class NotificacaoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // CLIENTE: pode ver apenas suas próprias
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente'],
                    ],
                    // SECRETÁRIO: acesso total
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['secretario'],
                    ],
                    // GERENTE: acesso total (por herança)
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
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
    $searchModel = new NotificacaoSearch();
    $user = Yii::$app->user->identity;

    $dataProvider = $searchModel->search($this->request->queryParams);
$dataProvider->query->with(['cliente', 'funcionario']); 


    // Cliente vê apenas suas notificações
    if ($user->perfil === 'cliente') {
        $searchModel->id_cliente = $user->id;
    }

    // Funcionário vê tudo, exceto as notificações que ele próprio enviou
    if (in_array($user->perfil, ['secretario', 'gerente'])) {
        $searchModel->excludeFuncionario = $user->id;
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

    // Marcar como lida se ainda não foi lida
    if ((int)$model->lida === 0) {
        $model->lida = 1;
        $model->save(false); // salva sem validar, apenas esse campo
    }

    // Cliente só pode ver sua notificação
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para ver esta notificação.');
    }

    return $this->render('view', ['model' => $model]);
}


    public function actionCreate()
    {
        $model = new Notificacao();

        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem criar notificações.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_notificacao]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem atualizar notificações.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_notificacao]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
{
    if (Yii::$app->user->identity->perfil === 'cliente') {
        throw new ForbiddenHttpException('Clientes não podem apagar notificações.');
    }

    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}


    protected function findModel($id)
{
   
    $model = Notificacao::find()
        ->with(['cliente', 'funcionario'])
        ->where(['id_notificacao' => $id])
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException('A notificação não foi encontrada.');
    }

    // Cliente só pode aceder às suas notificações
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para ver esta notificação.');
    }

    return $model;
}

}
