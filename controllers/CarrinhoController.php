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
        $dataProvider->query->with(['cliente', 'itemcarrinhos.variacao.produto']);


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
    
        // Defina o id_cliente antes de carregar os dados
        $model->id_cliente = Yii::$app->user->identity->id;
    
        if ($this->request->isPost) {
            $id_variacao = Yii::$app->request->post('id_variacao');
            if ($id_variacao) {
                $variacao = \app\models\Variacaoproduto::findOne($id_variacao);
                $produto = $variacao->produto ?? null;
    
                if ($produto && $produto->disponivel) {
                    $jaRegistrado = \app\models\InteresseProduto::find()
                        ->where([
                            'id_cliente' => Yii::$app->user->identity->id,
                            'id_produto' => $produto->id_produto,
                            'notificado' => false
                        ])
                        ->exists();
    
                    if (!$jaRegistrado) {
                        $interesse = new \app\models\InteresseProduto();
                        $interesse->id_cliente = Yii::$app->user->identity->id;
                        $interesse->id_produto = $produto->id_produto;
                        $interesse->save(false);
                    }
    
                    Yii::$app->session->setFlash('info', 'Este produto está indisponivel no momento. Você será notificado quando estiver disponível.');
                    return $this->redirect(['produto/view', 'id' => $produto->id_produto]);
                }
            }

    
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
    
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
    
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_carrinho]);
        }
    
        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }
    
        return $this->render('update', ['model' => $model]);
    }
    
    public function actionDelete($id)
{
    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}

/**
 * Finds the Carrinho model based on its primary key value.
 *
 * @param int $id Id Carrinho
 * @return Carrinho the loaded model
 * @throws NotFoundHttpException if the model cannot be found
 */
    protected function findModel($id)
    {
           /** @var Carrinho|null $model */
    $model = Carrinho::find()
    ->with(['cliente', 'itemcarrinhos.variacao.produto']) // Eager loading de relações necessárias
    ->where(['id_carrinho' => $id])
    ->one();

    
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
