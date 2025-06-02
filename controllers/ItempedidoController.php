<?php

namespace app\controllers;

use Yii;
use app\models\Itempedido;
use app\models\search\ItempedidoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class ItempedidoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // CLIENTE - apenas index e view
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    // SECRETÁRIO - CRUD completo
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['secretario'],
                    ],
                    // GERENTE - herda acesso total
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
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
        $searchModel = new ItempedidoSearch();

        // Se for cliente, só pode ver os seus próprios itens
       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }

        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['pedido.cliente', 'variacao.produto']);
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        // Cliente só pode visualizar se for dono do pedido
       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            if ($model->pedido->id_cliente !== Yii::$app->user->identity->id) {
                throw new ForbiddenHttpException('Você não tem permissão para visualizar este item.');
            }
        }

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Itempedido();

        // Clientes não podem criar
        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Apenas funcionários podem criar itens de pedido.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_item]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Cliente não pode editar
        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Apenas funcionários podem editar itens de pedido.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_item]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
    
        if (Yii::$app->user->identity->perfil === 'cliente') {
            throw new ForbiddenHttpException('Apenas funcionários podem excluir itens de pedido.');
        }
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Itempedido::find()
        ->with(['pedido.cliente', 'variacao.produto'])
        ->where(['id_item' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('O item de pedido não foi encontrado.');
        }
    
        // Restrições para clientes: só acessa item de pedidos seus
        if (Yii::$app->user->identity->perfil === 'cliente' &&
            $model->pedido->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
        }
    
        return $model;
    }
    
}
