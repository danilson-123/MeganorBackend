<?php

namespace app\controllers;

use Yii;
use app\models\Marca;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class MarcaController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => fn($rule, $action) =>
                            Yii::$app->user->can('gerente') || Yii::$app->user->can('secretario'),
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $marcas = Marca::find()->all();

        return $this->render('index', [
            'dataProvider' => new \yii\data\ArrayDataProvider([
                'allModels' => $marcas,
                'pagination' => [
                    'pageSize' => 20,
                ],
            ]),
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Marca();

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'imagem');
            if ($file) {
                $path = $model->saveWebpImage($file);
                if ($path) {
                    $model->imagem = $path;
                }
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id_marca]);
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldImage = $model->imagem;

        if ($model->load(Yii::$app->request->post())) {
            $file = UploadedFile::getInstance($model, 'imagem');
            if ($file) {
                $path = $model->saveWebpImage($file);
                if ($path) {
                    $model->imagem = $path;
                    if (file_exists($oldImage)) {
                        unlink($oldImage);
                    }
                }
            } else {
                $model->imagem = $oldImage;
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id_marca]);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if (file_exists($model->imagem)) {
            unlink($model->imagem);
        }
        $model->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Marca::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Marca não encontrada.');
    }
}
