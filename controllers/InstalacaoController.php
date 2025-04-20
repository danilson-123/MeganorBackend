<?php

namespace app\controllers;

use Yii;
use app\models\Instalacao;
use app\models\search\InstalacaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter; 
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class InstalacaoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // CLIENTE: pode ver e listar as próprias instalações
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente'],
                    ],
                    // SECRETÁRIO: pode gerir (exceto deletar)
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create', 'update'],
                        'roles' => ['secretario'],
                    ],
                    // GERENTE: pode tudo
                    [
                        'allow' => true,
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
        $searchModel = new InstalacaoSearch();
    
        $params = $this->request->queryParams;
    
        // Se for cliente, força filtro pelo id_cliente via join com pedido
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $params['cliente_id'] = Yii::$app->user->identity->id;
        }
    
        $dataProvider = $searchModel->search($params);
    
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    

    public function actionView($id)
    {
        $model = $this->findModel($id);

        // Cliente só pode ver a própria instalação
       if (
            Yii::$app->user->identity->perfil === 'cliente' &&
            $model->pedido->id_cliente !== Yii::$app->user->identity->id
        ) 
        {
            throw new ForbiddenHttpException('Você não tem permissão para ver esta instalação.');
        }

        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        // Apenas secretário ou gerente
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }

        $model = new Instalacao();

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) { 
            Auditoria::registrar('Criação de instalaçãp', 'ID: ' . $model->id_instalacao);
            return $this->redirect(['view', 'id' => $model->id_instalacao]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        // Apenas secretário e gerente podem editar
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Acesso negado.');
        }

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
             Auditoria::registrar('Atualização de instalaçãp', 'ID: ' . $model->id_instalacao);
            return $this->redirect(['view', 'id' => $model->id_instalacao]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem excluir instalações.');
        }
    
        $model = $this->findModel($id);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de instalação', 'ID: ' . $model->id_instalacao);
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
{
    $model = Instalacao::findOne(['id_instalacao' => $id]);

    if ($model === null) {
        throw new NotFoundHttpException('Instalação não encontrada.');
    }

    // Restrição para cliente: só acessa sua instalação (ligada ao pedido)
    if (Yii::$app->user->identity->perfil === 'cliente' &&
        $model->pedido->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para acessar esta instalação.');
    }

    return $model;
}

}
