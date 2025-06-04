<?php

namespace app\controllers;

use Yii;
use app\models\Endereco;
use app\models\search\EnderecoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class EnderecoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Cliente: pode criar, ver, listar, editar, apagar apenas os seus
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update', 'delete'],
                        'roles' => ['cliente', 'cliente_profissional'],
                    ],
                    // Secretário e Gerente: apenas podem visualizar todos os endereços (leitura)
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario', 'gerente'],
                    ],
                ],
                'denyCallback' => function () {
                    throw new ForbiddenHttpException('Acesso negado.');
                },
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
        $searchModel = new EnderecoSearch();

        if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
      $searchModel->id_cliente = Yii::$app->user->identity->id;
      }

        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['cliente']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->verificarPermissao($model);

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
if (!in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
    throw new ForbiddenHttpException('Apenas clientes podem criar endereços.');
}

          $clienteId = Yii::$app->user->identity->id;
         // Verifica quantos endereços o cliente já possui
        $totalEnderecos = Endereco::find()->where(['id_cliente' => $clienteId])->count();

    if ($totalEnderecos >= 2) {
        Yii::$app->session->setFlash('error', 'Você não pode cadastrar mais de dois endereços.');
        return $this->redirect(['index']);
    }

        $model = new Endereco();
        $model->id_cliente = Yii::$app->user->identity->id;

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_endereco]);
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

        return $this->render('create', ['model' => $model]);
    }

  public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $this->verificarPermissao($model);

    // Verificar se está associado a algum pedido com status diferente de 'pendente'
    foreach ($model->pedidos as $pedido) {
        if ($pedido->status !== 'pendente') {
            Yii::$app->session->setFlash('error', 'Endereço associado a pedido que já foi processado. Não pode ser editado.');
            return $this->redirect(['view', 'id' => $model->id_endereco]);
        }
    }

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        return $this->redirect(['view', 'id' => $model->id_endereco]);
    }

    return $this->render('update', ['model' => $model]);
}


    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->verificarPermissao($model);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
{
    $model = Endereco::find()
    ->with(['cliente', 'pedidos'])
    ->where(['id_endereco' => $id])
    ->one();


    if ($model === null) {
        throw new NotFoundHttpException('Endereço não encontrado.');
    }

    // Restrição para clientes: só acessam os próprios endereços
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para acessar este endereço.');
    }

    return $model;
}

/**
 * Finds the Endereco model based on its primary key value.
 *
 * @param int $id Id Endereco
 * @return Endereco the loaded model
 * @throws NotFoundHttpException if the model cannot be found
 */

    protected function verificarPermissao($model)
    {
         /** @var Endereco|null $model */

    $perfil = Yii::$app->user->identity->perfil;
    $userId = Yii::$app->user->identity->id;


        if ($perfil === 'cliente' && $model->id_cliente !== $userId) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este endereço.');
        }

        // Secretário/Gerente podem ver qualquer endereço (mas não modificar)
    }
   
}
