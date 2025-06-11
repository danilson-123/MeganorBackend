<?php

namespace app\controllers;

use Yii;
use app\models\Permissao;
use app\components\Auditoria;
use app\models\search\PermissaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class PermissaoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Gerente tem acesso total
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['gerente'],
                    ],
                    // Secretário pode apenas visualizar
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario'],
                    ],
                    // Cliente não tem acesso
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
        $searchModel = new PermissaoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->joinWith('funcionario');
        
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
            throw new ForbiddenHttpException('Apenas o gerente pode criar permissões.');
        }

        $model = new Permissao();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Criação de permissão', 'ID: ' . $model->id_permissao);
            return $this->redirect(['view', 'id' => $model->id_permissao]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas o gerente pode atualizar permissões.');
        }

        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Atualização de permissão', 'ID: ' . $model->id_permissao);
            return $this->redirect(['view', 'id' => $model->id_permissao]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas o gerente pode excluir permissões.');
        }
    
        $model = $this->findModel($id); 
        Auditoria::registrar('Remoção de permissão', 'ID: ' . $model->id_permissao);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Permissao::find()
        ->with('funcionario')
        ->where(['id_permissao' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('Permissão não encontrada.');
        }
    
        // Restrição para SECRETÁRIO: só pode ver permissões dele próprio
        if (Yii::$app->user->identity->perfil === 'secretario' &&
            $model->id_funcionario !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar esta permissão.');
        }
    
        return $model;
    }
    
}
