<?php

namespace app\controllers;

use Yii;
use app\models\Funcionario;
use app\models\search\FuncionarioSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\components\Auditoria;


class FuncionarioController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // SECRETÁRIO — apenas pode ver
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['secretario'],
                    ],
                    // GERENTE — total controlo (CRUD completo)
                    [
                        'allow' => true,
                        'roles' => ['gerente'],
                    ],
                    [
    'allow' => true,
    'roles' => ['@'],
    'matchCallback' => function () {
        $user = Yii::$app->user->identity;

        if ($user->perfil === 'gerente') return true;

        if ($user->perfil === 'secretario') {
            $funcionario = \app\models\Funcionario::findOne($user->id);
            $action = Yii::$app->controller->action->id;

            if ($action === 'create') {
                return $funcionario && $funcionario->temPermissao(\app\models\Permissao::FUNCIONARIO_CRIAR);
            }

            if ($action === 'update') {
                return $funcionario && $funcionario->temPermissao(\app\models\Permissao::FUNCIONARIO_ATUALIZAR);
            }

            if (in_array($action, ['index', 'view'])) {
                return true;
            }

            return false;
        }

        return false;
    },
],

                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    /**
 * Lists all Funcionario models with relações carregadas.
 *
 * @return string
 */
    public function actionIndex()
    {
        $searchModel = new FuncionarioSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->query->with(['logalteracoes', 'notificacaos', 'permissaos']);
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
{
    $usuarioLogado = \app\models\Funcionario::find()
    ->with('permissaos')
    ->where(['id_funcionario' => Yii::$app->user->identity->id])
    ->one();

$temPermissao = $usuarioLogado && $usuarioLogado->temPermissao(\app\models\Permissao::FUNCIONARIO_CRIAR);

if ($usuarioLogado->perfil !== 'gerente' && !$temPermissao) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para criar funcionários.');
}

    $model = new Funcionario();

    // Gera uma senha aleatória segura
    $senhaGerada = Yii::$app->security->generateRandomString(12) . '@1Aa';
    $model->senha = $senhaGerada; // mostra no formulário (opcional)

    if ($this->request->isPost && $model->load($this->request->post())) {
        $model->setPassword($model->senha);

        if ($model->save(false)) {
            Yii::$app->session->setFlash('info', 'Funcionário criado com sucesso. A palavra-passe é: <strong>' . $senhaGerada . '</strong>. Guarde-a num local seguro!');
            return $this->redirect(['view', 'id' => $model->id_funcionario]);
        }
    }

    return $this->render('create', ['model' => $model]);
}

public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $usuarioLogado = Funcionario::find()
        ->with('permissaos')
        ->where(['id_funcionario' => Yii::$app->user->identity->id])
        ->one();

    $temPermissao = $usuarioLogado && $usuarioLogado->temPermissao(\app\models\Permissao::FUNCIONARIO_ATUALIZAR);

    if ($usuarioLogado->perfil !== 'gerente' && !$temPermissao) {
        throw new \yii\web\ForbiddenHttpException('Você não tem permissão para atualizar funcionários.');
    }

    if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {

        if (!empty($model->senha)) {
            $model->setPassword($model->senha);
        } else {
            $model->senha = $model->getOldAttribute('senha');
        }

        if ($model->save(false)) {
            \app\components\Auditoria::registrar('Atualização de funcionário', 'ID: ' . $model->id_funcionario);
            return $this->redirect(['view', 'id' => $model->id_funcionario]);
        }
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }

    return $this->render('update', ['model' => $model]);
}



    public function actionDelete($id)
    {
        if (Yii::$app->user->identity->perfil !== 'gerente') {
            throw new ForbiddenHttpException('Apenas gerentes podem apagar funcionários.');
        }
    
        $model = $this->findModel($id);
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de funcionário', 'ID: ' . $model->id_funcionario);
        }
    
        return $this->redirect(['index']);
    }
    

/**
 * Finds the Funcionario model with relações carregadas.
 *
 * @param int $id
 * @return Funcionario
 * @throws NotFoundHttpException
 */
protected function findModel($id)
{
    $model = Funcionario::find()
        ->with(['logalteracoes', 'notificacaos', 'permissaos']) // carregar relações
        ->where(['id_funcionario' => $id])
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException('Funcionário não encontrado.');
    }

    return $model;
}

}
