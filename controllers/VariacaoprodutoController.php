<?php

namespace app\controllers;

use Yii;
use app\models\Variacaoproduto;
use app\models\search\VariacaoprodutoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\components\Auditoria;
use yii\web\UploadedFile;

class VariacaoprodutoController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['cliente', 'secretario', 'gerente'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['gerente', 'secretario'],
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
        $searchModel = new VariacaoprodutoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        if (Yii::$app->user->identity->perfil === 'cliente') {
            $searchModel->clienteMode = true;
        }
    
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->pagination = false;
        $dataProvider->query->with(['produto.categoria']);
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
        throw new ForbiddenHttpException('Apenas gerentes ou secretários podem criar variações.');
    }

    $model = new Variacaoproduto();

    if ($this->request->isPost && $model->load($this->request->post())) {

        // PDF
        $upload = UploadedFile::getInstance($model, 'manual_instrucao');
        if ($upload) {
            $fileName = 'manual_' . time() . '.' . $upload->extension;
            $filePath = Yii::getAlias('@webroot/uploads/manuals/') . $fileName;

            if ($upload->saveAs($filePath)) {
                $model->manual_instrucao = 'uploads/manuals/' . $fileName;
            }
        }

        if ($model->save()) {
            Auditoria::registrar('Criação de variação de produto', 'ID: ' . $model->id_variacao);
            return $this->redirect(['view', 'id' => $model->id_variacao]);
        }
    }

    if (Yii::$app->request->isPjax) {
        return $this->renderPartial('_form', ['model' => $model]);
    }

    return $this->render('create', ['model' => $model]);
}

   public function actionUpdate($id)
{
    if (Yii::$app->user->identity->perfil !== 'gerente') {
        throw new ForbiddenHttpException('Apenas gerentes podem atualizar variações.');
    }

    $model = $this->findModel($id);
    $oldManual = $model->manual_instrucao;

    if ($this->request->isPost && $model->load($this->request->post())) {

        $upload = UploadedFile::getInstance($model, 'manual_instrucao');

        if ($upload) {
            $fileName = 'manual_' . time() . '.' . $upload->extension;
            $filePath = Yii::getAlias('@webroot/uploads/manuals/') . $fileName;

            if ($upload->saveAs($filePath)) {
                // Remover arquivo antigo, se existir
                if (!empty($oldManual) && file_exists(Yii::getAlias('@webroot/') . $oldManual)) {
                    @unlink(Yii::getAlias('@webroot/') . $oldManual);
                }

                $model->manual_instrucao = 'uploads/manuals/' . $fileName;
            }
        } else {
            // Nenhum novo arquivo enviado, manter o anterior
            $model->manual_instrucao = $oldManual;
        }

        if ($model->save()) {
            Auditoria::registrar('Atualização de variação de produto', 'ID: ' . $model->id_variacao);
            return $this->redirect(['view', 'id' => $model->id_variacao]);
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
        throw new ForbiddenHttpException('Apenas gerentes podem apagar variações.');
    }

    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    } else {
        Auditoria::registrar('Remoção de variação de produto', 'ID: ' . $model->id_variacao);
    }

    return $this->redirect(['index']);
}


    protected function findModel($id)
    {
        $model = Variacaoproduto::find()
        ->with(['produto.categoria']) // eager loading para evitar N+1
        ->where(['id_variacao' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('A variação solicitada não existe.');
        }
    
        // Nenhuma restrição adicional, pois é uma entidade pública
    
        return $model;
    }
    
}
