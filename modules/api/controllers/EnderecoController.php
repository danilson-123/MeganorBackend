<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\models\Endereco;
use app\models\Pedido;

class EnderecoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        return $behaviors;
    }

    // GET /api/endereco
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;

        if (!in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
            throw new ForbiddenHttpException('Apenas clientes podem aceder a esta funcionalidade.');
        }

        return Endereco::find()->where(['id_cliente' => $user->id])->all();
    }

    // GET /api/endereco/{id}
    public function actionView($id)
    {
        $endereco = $this->findModel($id);
        return $endereco;
    }

    // POST /api/endereco
    public function actionCreate()
    {
        $user = Yii::$app->user->identity;

        if (!in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
            throw new ForbiddenHttpException('Apenas clientes podem criar endereços.');
        }

        $count = Endereco::find()->where(['id_cliente' => $user->id])->count();
        if ($count >= 2) {
            return ['error' => 'Limite de 2 endereços por cliente atingido.'];
        }

        $model = new Endereco();
        $model->id_cliente = $user->id;

        if ($model->load(Yii::$app->request->post(), '') && $model->save()) {
            return $model;
        }

        Yii::$app->response->statusCode = 422;
        return $model->getErrors();
    }

    // PUT /api/endereco/{id}
    public function actionUpdate($id)
    {
        $user = Yii::$app->user->identity;

        $model = Endereco::find()
            ->where(['id_endereco' => $id, 'id_cliente' => $user->id])
            ->with('pedidos')
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Endereço não encontrado.');
        }

        // Bloqueia edição se tiver pedido processado
        foreach ($model->pedidos as $pedido) {
            if ($pedido->status !== 'pendente') {
                throw new ForbiddenHttpException('Endereço vinculado a pedido já processado. Não pode ser editado.');
            }
        }

        $data = Yii::$app->request->bodyParams;

        foreach (['rua', 'cidade', 'codigo_postal', 'pais'] as $attr) {
            if (isset($data[$attr])) {
                $model->$attr = $data[$attr];
            }
        }

        if (!$model->validate()) {
            Yii::$app->response->statusCode = 422;
            return ['error' => 'Erro de validação.', 'detalhes' => $model->getErrors()];
        }

        if (!$model->save(false)) {
            Yii::$app->response->statusCode = 500;
            return ['error' => 'Falha ao salvar endereço.'];
        }

        $model->refresh();

        return [
            'message' => 'Endereço atualizado com sucesso.',
            'endereco' => $model,
        ];
    }

    // DELETE /api/endereco/{id}
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        foreach ($model->pedidos as $pedido) {
            if (in_array($pedido->status, ['pendente', 'confirmado', 'enviado'])) {
                throw new ForbiddenHttpException('Não é possível apagar endereço com pedido ativo associado.');
            }
        }

        try {
            if ($model->delete()) {
                return ['message' => 'Endereço apagado com sucesso.'];
            }
        } catch (\yii\db\IntegrityException $e) {
            Yii::$app->response->statusCode = 409;
            return ['error' => 'Erro de integridade: este endereço está associado a pedidos e não pode ser removido.'];
        }

        Yii::$app->response->statusCode = 500;
        return ['error' => 'Erro ao tentar apagar endereço.'];
    }

    protected function findModel($id)
    {
        $user = Yii::$app->user->identity;

        $model = Endereco::find()
            ->where(['id_endereco' => $id, 'id_cliente' => $user->id])
            ->with('pedidos')
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Endereço não encontrado.');
        }

        return $model;
    }
}
