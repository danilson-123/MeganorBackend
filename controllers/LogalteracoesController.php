<?php

namespace app\controllers;

use Yii;
use app\models\Logalteracoes;
use app\models\search\LogalteracoesSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class LogalteracoesController extends Controller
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
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario', 'gerente'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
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
        $searchModel = new LogalteracoesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with('funcionario');
        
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
            throw new ForbiddenHttpException('Apenas gerentes podem criar logs de alterações.');
        }

        $model = new Logalteracoes();
        $model->data = date('Y-m-d H:i:s');
        $model->id_funcionario = Yii::$app->user->identity->id;

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_log]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem editar logs.');
        }

        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_log]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }


        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem excluir logs.');
        }
    
        $model = $this->findModel($id);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Logalteracoes::find()
        ->with('funcionario')
        ->where(['id_log' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('O log de alteração não foi encontrado.');
        }
    
        // Restrição para secretário: só vê seus próprios logs
        if (Yii::$app->user->identity->perfil === 'secretario' &&
            $model->id_funcionario !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar este log.');
        }
    
        return $model;
    }
    
}
