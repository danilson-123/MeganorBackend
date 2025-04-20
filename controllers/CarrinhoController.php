<?php

namespace app\controllers;

use Yii;
use app\models\Carrinho;
use app\models\search\CarrinhoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;

class CarrinhoController extends Controller
{
    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        // Bloqueio absoluto para quem não for cliente
        $user = Yii::$app->user->identity;
        if (!$user || $user->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Acesso negado. Apenas clientes podem acessar o carrinho.');
        }

        return true;
    }

    public function behaviors()
    {
        return [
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
        $searchModel = new CarrinhoSearch();
        $searchModel->id_cliente = Yii::$app->user->identity->id;

        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        //$this->checkAccess($model);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Carrinho();
    
        // ⚠️ Defina o id_cliente antes de carregar os dados
        $model->id_cliente = Yii::$app->user->identity->id;
    
        if ($this->request->isPost) {
            // Agora o load respeita o id_cliente setado
            $model->created_at = date('Y-m-d H:i:s');
            $model->updated_at = date('Y-m-d H:i:s');
    
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id_carrinho]);
            }
    
            Yii::$app->session->setFlash('error', 'Erro ao criar carrinho. Verifique os dados.');
        }
    
        return $this->render('create', ['model' => $model]);
    }
    

    public function actionDelete($id)
{
    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}


    protected function findModel($id)
    {
        $model = Carrinho::findOne($id);
    
        if ($model === null) {
            throw new NotFoundHttpException('Carrinho não encontrado.');
        }
    
        // Restrição: cliente só acessa o próprio carrinho
        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este carrinho.');
        }
    
        return $model;
    }
    

    /* protected function checkAccess($model)
    {
        $userId = Yii::$app->user->identity->id;

        if ($model->id_cliente != $userId) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar esse carrinho.');
        }
    }
   */
}
