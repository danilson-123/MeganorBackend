<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use app\models\Banner;

class BannerController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                        'matchCallback' => function () {
                            return in_array(Yii::$app->user->identity->perfil ?? '', ['gerente', 'secretario']);
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Banner::find()->orderBy(['ordem' => SORT_ASC]),
            'pagination' => ['pageSize' => 12],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate()
    {
        $model = new Banner();

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $model->uploadFicheiro = UploadedFile::getInstance($model, 'uploadFicheiro');

            if ($model->uploadFicheiro && $model->uploadImagem() && $model->save(false)) {
                Yii::$app->session->setFlash('success', 'Banner criado com sucesso.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao criar banner. Verifique os dados e o envio da imagem.');
            }
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = Banner::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException("Banner não encontrado.");
        }

        if (Yii::$app->request->isPost) {
            $model->load(Yii::$app->request->post());
            $upload = UploadedFile::getInstance($model, 'uploadFicheiro');

            if ($upload) {
                $model->uploadFicheiro = $upload;
                $model->uploadImagem();
            }

            if ($model->save(false)) {
                Yii::$app->session->setFlash('success', 'Banner atualizado com sucesso.');
                return $this->redirect(['index']);
            } else {
                Yii::$app->session->setFlash('error', 'Erro ao atualizar o banner.');
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = Banner::findOne($id);
        if ($model) {
            $model->delete();
        }
        return $this->redirect(['index']);
    }

    public function actionView($id)
    {
        $model = Banner::findOne($id);
        if (!$model) {
            throw new \yii\web\NotFoundHttpException("Banner não encontrado.");
        }

        return $this->render('view', ['model' => $model]);
    }
}
