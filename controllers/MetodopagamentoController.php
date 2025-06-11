<?php

namespace app\controllers;

use Yii;
use app\models\Metodopagamento;
use app\models\search\MetodopagamentoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class MetodopagamentoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Gerente e Secretário: total acesso
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['gerente', 'secretario'],
                    ],
                    // Cliente: apenas visualiza
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'cliente_profissional'],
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
        $searchModel = new MetodopagamentoSearch();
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
        if (!in_array(Yii::$app->user->identity->perfil, ['gerente', 'secretario'])) {
            throw new ForbiddenHttpException('Apenas gerente ou secretário podem criar métodos de pagamento.');
        }

        $model = new Metodopagamento();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Criação de metodo de pagamento', 'ID: ' . $model->id_metodo);
            return $this->redirect(['view', 'id' => $model->id_metodo]);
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
        $model = $this->findModel($id);

        if (!in_array(Yii::$app->user->identity->perfil, ['gerente', 'secretario'])) {
            throw new ForbiddenHttpException('Apenas gerente ou secretário podem atualizar.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            Auditoria::registrar('Atualização de metodo de pagamento', 'ID: ' . $model->id_metodo);
            return $this->redirect(['view', 'id' => $model->id_metodo]);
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
        if (!in_array(Yii::$app->user->identity->perfil, ['gerente', 'secretario'])) {
            throw new ForbiddenHttpException('Apenas gerente ou secretário podem excluir.');
        }
    
        $model = $this->findModel($id); 
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de metodo de pagamento', 'ID: ' . $model->id_metodo);
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Metodopagamento::find()
        ->with('pedidos') 
        ->where(['id_metodo' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('Método de pagamento não encontrado.');
        }
    
        // Proteção redundante contra clientes tentando aceder por URL a métodos não permitidos
        $action = Yii::$app->controller->action->id;
     if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) &&
     !in_array($action, ['index', 'view'])) {
            throw new ForbiddenHttpException('Você não tem permissão para realizar esta ação.');
        }
    
        return $model;
    }
    
}
