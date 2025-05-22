<?php

namespace app\controllers;
use Yii;
use app\models\Avaliacao;
use app\models\search\AvaliacaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl; 
use yii\web\ForbiddenHttpException;


/**
 * AvaliacaoController implements the CRUD actions for Avaliacao model.
 */
class AvaliacaoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    // Acesso para CLIENTE
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'create'],
                        'roles' => ['cliente'],
                    ],
                    // Acesso para SECRETÁRIO
                    [
                        'allow' => true,
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['secretario'],
                    ],
                    // Gerente: pode ver, indexar, atualizar e deletar — mas não criar
                     [
                        'allow' => true,
                        'actions' => ['index', 'view', 'update', 'delete'],
                        'roles' => ['gerente'],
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

    /**
     * Lists all Avaliacao models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AvaliacaoSearch();
    
        // Se for cliente, vê apenas as próprias avaliações
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }
    
        $dataProvider = $searchModel->search($this->request->queryParams);

        $dataProvider->query->with(['cliente', 'variacao.produto']); // <-- força o carregamento otimizado

    
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    

    /**
     * Displays a single Avaliacao model.
     * @param int $id_avaliacao Id Avaliacao
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
  public function actionView($id)
{
    $model = $this->findModel($id);

    $usuario = Yii::$app->user->identity;
    $idFuncionario = is_numeric($usuario->id) ? $usuario->id : explode('_', $usuario->id)[1] ?? null;

    // Apenas funcionários registram visualização
    if ($idFuncionario && in_array($usuario->perfil, ['gerente', 'secretario'])) {
        $jaVisualizada = \app\models\AvaliacaoVisualizada::find()
            ->where(['id_avaliacao' => $model->id_avaliacao, 'id_funcionario' => $idFuncionario])
            ->exists();

        if (!$jaVisualizada) {
            $registro = new \app\models\AvaliacaoVisualizada([
                'id_avaliacao' => $model->id_avaliacao,
                'id_funcionario' => $idFuncionario,
            ]);
            $registro->save(false);
        }
    }

    // Cliente só pode ver a própria avaliação
    if ($usuario->perfil === 'cliente' && $model->id_cliente !== $usuario->id) {
        throw new ForbiddenHttpException('Você não tem permissão para visualizar esta avaliação.');
    }

    return $this->render('view', ['model' => $model]);
}

    
    
    
    /**
     * Creates a new Avaliacao model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Avaliacao();
    
        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem criar avaliações.');
        }
    
        $model->id_cliente = Yii::$app->user->identity->id;
        $model->data_avaliacao = date('Y-m-d');
    
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');
    
            if ($model->uploadFicheiro && $model->validate()) {
                $webpPath = $model->saveWebpImage($model->uploadFicheiro);
                if ($webpPath) {
                    $model->imagem = $webpPath;
                }
            }
    
            if ($model->save(false)) {
                \app\components\Auditoria::registrar('Avaliação criada', 'Cliente ID: ' . $model->id_cliente);
                return $this->redirect(['view', 'id' => $model->id_avaliacao]);
            }
        } else {
            $model->loadDefaultValues();
        }
    
        // Renderização correta, SEM depender do POST
        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }
    
        return $this->render('create', ['model' => $model]);
    }
    

    /**
     * Updates an existing Avaliacao model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_avaliacao Id Avaliacao
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
{
    $model = $this->findModel($id); // Primeiro carrega o model

    // Cliente não pode atualizar, apenas gerente e secretário
    if (
        Yii::$app->user->identity->perfil === 'cliente' &&
        $model->id_cliente !== Yii::$app->user->identity->id
    ) {
        throw new ForbiddenHttpException('Você não tem permissão para atualizar esta avaliação.');
    }

    if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
        return $this->redirect(['view', 'id' => $model->id_avaliacao]);
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }
    
    return $this->render('update', [
        'model' => $model,
    ]);
}

    

    /**
     * Deletes an existing Avaliacao model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_avaliacao Id Avaliacao
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */

     public function actionDelete($id)
{
    $model = $this->findModel($id);

    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Você não tem permissão para apagar esta avaliação.');
    }

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}

     

    /**
     * Finds the Avaliacao model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_avaliacao Id Avaliacao
     * @return Avaliacao the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */

     protected function findModel($id)
     {
           /** @var Avaliacao|null $model */
           $model = Avaliacao::find()
           ->with(['cliente', 'variacao.produto'])
           ->where(['id_avaliacao' => $id])
           ->one();
       
         if ($model === null) {
             throw new NotFoundHttpException('A avaliação não foi encontrada.');
         }
     
         //Restrição para clientes: só acessa a própria avaliação
         if (Yii::$app->user->identity->perfil === 'cliente' &&
             $model->id_cliente !== Yii::$app->user->identity->id) {
             throw new ForbiddenHttpException('Você não tem permissão para acessar esta avaliação.');
         }
     
         return $model;
     }
     
}
