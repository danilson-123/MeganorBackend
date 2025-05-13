<?php

namespace app\controllers;

use Yii;
use app\components\Auditoria;
use app\models\Produto;
use app\models\search\ProdutoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

class ProdutoController extends Controller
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
                        'roles' => ['cliente'],
                    ],
                    [
                        'allow' => true,
                        'roles' => ['secretario'],
                    ],
                    [
                        'allow' => true,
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

    public function actionIndex()
    {
        $searchModel = new ProdutoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

         // Detecta perfil
    if (Yii::$app->user->identity->perfil === 'cliente') {
        $searchModel->clienteMode = true;
    }

    $dataProvider = $searchModel->search($this->request->queryParams);
    $dataProvider->query->with(['categoria']);
    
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
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Apenas funcionários podem criar produtos.');
        }

        $model = new Produto();

        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');
        
            if ($model->uploadFicheiro && $model->validate()) {
                $webpPath = $model->saveWebpImage($model->uploadFicheiro);
                if ($webpPath) {
                    $model->imagem = $webpPath;
                    Auditoria::registrar('Upload de imagem do produto', 'Produto ID: ' . $model->id_produto . ' | Ficheiro: ' . $model->imagem);
                }
            }
        
            if ($model->save(false)) {
                Auditoria::registrar($this->action->id === 'create' ? 'Criação de produto' : 'Atualização de produto', 'ID: ' . $model->id_produto);
                return $this->redirect(['view', 'id' => $model->id_produto]);
            }
        }
        

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }


        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Sem permissão para atualizar.');
        }

        $model = $this->findModel($id);
        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->uploadFicheiro = \yii\web\UploadedFile::getInstance($model, 'uploadFicheiro');
        
            if ($model->uploadFicheiro && $model->validate()) {
                if ($model->imagem && file_exists(Yii::getAlias('@webroot/' . $model->imagem))) {
                    unlink(Yii::getAlias('@webroot/' . $model->imagem));
                }
                $webpPath = $model->saveWebpImage($model->uploadFicheiro);
                if ($webpPath) {
                    $model->imagem = $webpPath;
                    Auditoria::registrar('Upload de imagem do produto', 'Produto ID: ' . $model->id_produto . ' | Ficheiro: ' . $model->imagem);
                }
            }
        
            if ($model->save(false)) {
                Auditoria::registrar($this->action->id === 'create' ? 'Criação de produto' : 'Atualização de produto', 'ID: ' . $model->id_produto);
                return $this->redirect(['view', 'id' => $model->id_produto]);
            }
        }
        

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }


        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
    
        if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
            throw new ForbiddenHttpException('Sem permissão para deletar.');
        }
    
        if (!$model->delete()) {
            Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
        } else {
            Auditoria::registrar('Remoção de produto', 'ID: ' . $model->id_produto);
        }
    
        return $this->redirect(['index']);
    }
    

    protected function findModel($id)
    {
        $model = Produto::find()
        ->with(['categoria']) // Pré-carregamento da relação
        ->where(['id_produto' => $id])
        ->one();
    
        if ($model === null) {
            throw new NotFoundHttpException('O produto solicitado não existe.');
        }
    
        // Produtos são públicos, não há restrição por cliente, mas mantemos padrão de consistência
        return $model;
    }
    
}
