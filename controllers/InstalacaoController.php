<?php

namespace app\controllers;

use app\models\Instalacao;
use app\models\search\InstalacaoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * InstalacaoController implements the CRUD actions for Instalacao model.
 */
class InstalacaoController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Instalacao models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new InstalacaoSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Instalacao model.
     * @param int $id_instalacao Id Instalacao
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id_instalacao)
    {
        return $this->render('view', [
            'model' => $this->findModel($id_instalacao),
        ]);
    }

    /**
     * Creates a new Instalacao model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Instalacao();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id_instalacao' => $model->id_instalacao]);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Instalacao model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id_instalacao Id Instalacao
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id_instalacao)
    {
        $model = $this->findModel($id_instalacao);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id_instalacao' => $model->id_instalacao]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Instalacao model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id_instalacao Id Instalacao
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id_instalacao)
    {
        $this->findModel($id_instalacao)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Instalacao model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id_instalacao Id Instalacao
     * @return Instalacao the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id_instalacao)
    {
        if (($model = Instalacao::findOne(['id_instalacao' => $id_instalacao])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
