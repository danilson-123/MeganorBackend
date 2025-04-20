<?php

namespace app\controllers;

use Yii;
use app\models\Mensagem;
use app\models\search\MensagemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class MensagemController extends Controller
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
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['gerente'],
                    ],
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
        $searchModel = new MensagemSearch();

        if (Yii::$app->user->identity->perfil === 'cliente') {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }

        $dataProvider = $searchModel->search($this->request->queryParams);
        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar esta mensagem.');
        }

        return $this->render('view', compact('model'));
    }

    public function actionCreate()
    {
        $model = new Mensagem();

        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem enviar mensagens.');
        }

        $model->id_cliente = Yii::$app->user->identity->id;
        $model->data_envio = date('Y-m-d');
        $model->respondido = 0;

        if ($model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_mensagem]);
        }

        return $this->render('create', compact('model'));
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem atualizar mensagens.');
        }

        if ($model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_mensagem]);
        }

        return $this->render('update', compact('model'));
    }

    public function actionDelete($id)
    {
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Você não tem permissão para excluir esta mensagem.');
        }
    
        $model = $this->findModel($id);
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Mensagem::findOne(['id_mensagem' => $id]);
    
        if ($model === null) {
            throw new NotFoundHttpException('A mensagem não foi encontrada.');
        }
    
        // Restrição para clientes: só acessam suas próprias mensagens
        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar esta mensagem.');
        }
    
        return $model;
    }
    
}
