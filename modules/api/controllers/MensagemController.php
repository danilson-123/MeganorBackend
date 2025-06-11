<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\auth\HttpBearerAuth;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Mensagem;
use app\models\search\MensagemSearch;
use yii\web\UploadedFile;
use app\models\MensagemOcultaCliente;


class MensagemController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        return $behaviors;
    }

    public function actionIndex()
    {
        $searchModel = new MensagemSearch();

        // 🟢 Mesma lógica do backend: fixa id_cliente para clientes
        if (Yii::$app->user->identity->perfil === 'cliente') {
            $searchModel->id_cliente = Yii::$app->user->identity->id;
        }

        // 🟢 load() sem prefixo (igual ao controller web)
        $searchModel->load(Yii::$app->request->queryParams, '');

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->with('cliente');

        return $dataProvider->getModels();
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $usuario = Yii::$app->user->identity;

        if ($usuario->perfil === 'cliente' && $model->id_cliente !== $usuario->id) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar esta mensagem.');
        }

        return $model;
    }

   public function actionCreate()
{
    $model = new Mensagem();

    if (Yii::$app->user->identity->perfil !== 'cliente') {
        throw new ForbiddenHttpException('Apenas clientes podem enviar mensagens.');
    }

    $model->id_cliente = Yii::$app->user->identity->id;
    $model->data_envio = date('Y-m-d');
    $model->respondido = 0;

    $params = Yii::$app->request->getBodyParams();
    $model->load($params, '');

    $model->uploadFicheiro = \yii\web\UploadedFile::getInstanceByName('uploadFicheiro');

    if ($model->assunto === 'Pedido de Apoio ao Cliente' && !$model->uploadFicheiro) {
        return ['error' => 'Imagem obrigatória para pedidos de apoio.'];
    }

    if ($model->uploadFicheiro && $model->validate()) {
        $webpPath = $model->saveWebpImage($model->uploadFicheiro);
        if ($webpPath) {
            $model->imagem = $webpPath;
        }
    }

    if ($model->validate() && $model->save(false)) {
        return ['success' => true, 'mensagem' => $model];
    }

    return ['success' => false, 'errors' => $model->getErrors()];
}


    public function actionDelete($id)
{
    $user = Yii::$app->user->identity;
    $mensagem = Mensagem::findOne($id);

    if (!$mensagem) {
        throw new NotFoundHttpException("Mensagem não encontrada.");
    }

    if ($user->perfil !== 'cliente') {
        throw new ForbiddenHttpException("Apenas clientes podem ocultar mensagens via API.");
    }

    if ($mensagem->id_cliente != $user->id) {
        throw new ForbiddenHttpException("Você não tem permissão para ocultar esta mensagem.");
    }

    $jaOcultada = MensagemOcultaCliente::find()
        ->where([
            'id_mensagem' => $mensagem->id_mensagem,
            'id_cliente' => $user->id,
        ])
        ->exists();

    if (!$jaOcultada) {
        $registro = new MensagemOcultaCliente([
            'id_mensagem' => $mensagem->id_mensagem,
            'id_cliente' => $user->id,
            'ocultada_em' => date('Y-m-d H:i:s'),
        ]);
        $registro->save(false);
    }

    return ['message' => 'Mensagem ocultada com sucesso.'];
}


    protected function findModel($id)
    {
        $model = Mensagem::find()
            ->with('cliente')
            ->where(['id_mensagem' => $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Mensagem não encontrada.');
        }

        return $model;
    }
}
