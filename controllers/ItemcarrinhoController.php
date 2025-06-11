<?php

namespace app\controllers;

use Yii;
use app\models\Itemcarrinho;
use app\models\search\ItemcarrinhoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

/**
 * ItemcarrinhoController implements the CRUD actions for Itemcarrinho model.
 */
class ItemcarrinhoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Cliente pode tudo do próprio carrinho
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    // Secretário e Gerente só podem visualizar
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario', 'gerente'],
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
        $searchModel = new ItemcarrinhoSearch();
    
        // Se for cliente, procura o carrinho dele e filtra os itens
       if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            $carrinho = \app\models\Carrinho::findOne(['id_cliente' => Yii::$app->user->identity->id]);
            if ($carrinho) {
                $searchModel->id_carrinho = $carrinho->id_carrinho;
            } else {
                // Carrinho não existe, retorna vazio
                $searchModel->id_carrinho = -1;
            }
        }
    
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['carrinho', 'variacao.produto']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    
    

    public function actionView($id)
    {
        $model = $this->findModel($id);

       /* if (Yii::$app->user->identity->perfil === 'cliente' && $model->carrinho->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para visualizar este item.');
        }*/

        return $this->render('view', [
            'model' => $model,
        ]);
    }

   
    public function actionCreate()
    {
        if (!in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
            throw new ForbiddenHttpException('Apenas clientes podem adicionar itens ao carrinho.');
        }
    
        $model = new Itemcarrinho();
    
        if ($this->request->isPost && $model->load($this->request->post())) {
            // Buscar o carrinho do cliente logado
            $carrinho = \app\models\Carrinho::findOne([
                'id_carrinho' => $model->id_carrinho,
                'id_cliente' => Yii::$app->user->identity->id,
            ]);
    
            // Se não for o dono do carrinho, bloqueia
            if (!$carrinho) {
                throw new ForbiddenHttpException('Você não tem permissão para adicionar itens a este carrinho.');
            }
    
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id_item]);
            }
        } else {
            $model->loadDefaultValues();
        }
    
        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }
    
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

       /* if (Yii::$app->user->identity->perfil !== 'cliente' || $model->carrinho->id_cliente !== Yii::$app->user->identity->id) {
            throw new ForbiddenHttpException('Você não tem permissão para atualizar este item.');
        }*/

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_item]);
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
    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}
    

    protected function findModel($id)
{
    $model = Itemcarrinho::find()
    ->with(['carrinho.cliente', 'variacao.produto']) // <- otimização de navegação
    ->where(['id_item' => $id])
    ->one();

    if ($model === null) {
        throw new NotFoundHttpException('O item não foi encontrado.');
    }

    // Restrição: cliente só acessa os próprios itens de carrinho
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->carrinho->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para acessar este item.');
    }

    return $model;
}

}
