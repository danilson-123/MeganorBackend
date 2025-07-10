<?php

namespace app\modules\api\controllers;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use app\models\Cliente;
use app\models\Carrinho;

class ClienteController extends ActiveController
{
    public $modelClass = 'app\models\Cliente';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['create'],
        ];

        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:3000'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'OPTIONS', 'PUT'],
                'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type'],
                'Access-Control-Allow-Credentials' => true,
            ],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['delete']); // Mantém o 'update'
        return $actions;
    }

    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['view', 'update', 'index'])) {
            $userId = Yii::$app->user->identity->getRealId();
            $perfil = Yii::$app->user->identity->perfil ?? null;

            if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
                throw new ForbiddenHttpException('Apenas clientes autenticados podem acessar.');
            }

            if ($model !== null && $model->id_cliente != $userId) {
                throw new ForbiddenHttpException('Você só pode acessar os seus próprios dados.');
            }

            if ($action === 'index') {
                throw new ForbiddenHttpException('Você não tem permissão para listar os clientes.');
            }
        }
    }

    public function actionCreate()
    {
        $model = new Cliente();
        $model->scenario = 'create';

        $data = Yii::$app->request->post();
        $model->nome = $data['nome'] ?? null;
        $model->email = $data['email'] ?? null;
        $model->telefone = $data['telefone'] ?? null;

        $senhaPlana = $data['senha'] ?? null;
        if (!$model->nome || !$model->email || !$model->telefone || !$senhaPlana) {
            return ['success' => false, 'erro' => 'Campos obrigatórios em falta'];
        }

        $model->setPassword($senhaPlana);
        $model->perfil = 'cliente';
        $model->data_registo = date('Y-m-d');
        $model->ativo = 1;

        if (!empty($data['solicita_perfil_profissional'])) {
            $model->solicita_perfil_profissional = true;
            if (!empty($data['nif']) && preg_match('/^[0-9]{9,}$/', $data['nif'])) {
                $model->nif = $data['nif'];
            } else {
                return ['success' => false, 'erro' => 'NIF inválido. Deve conter pelo menos 9 dígitos.'];
            }
        }

        if ($model->save()) {
            $carrinho = new Carrinho();
            $carrinho->id_cliente = $model->id_cliente;
            $carrinho->created_at = date('Y-m-d H:i:s');
            $carrinho->updated_at = date('Y-m-d H:i:s');
            $carrinho->save(false);

            return [
                'success' => true,
                'message' => 'Conta criada com sucesso.',
                'cliente_id' => $model->id_cliente,
                'perfil' => $model->perfil,
            ];
        }

        return ['success' => false, 'errors' => $model->getErrors()];
    }

    public function actionPerfil()
    {
        $user = Yii::$app->user;

        if ($user->isGuest) {
            Yii::$app->response->statusCode = 401;
            return ['error' => 'Não autenticado.'];
        }

        /** @var \app\modules\api\models\ApiCliente $cliente */
        $cliente = $user->identity;

        $enderecos = [];
        foreach ($cliente->getEnderecos() as $endereco) {
            $enderecos[] = [
                'id_endereco' => $endereco->id_endereco,
                'rua' => $endereco->rua,
                'cidade' => $endereco->cidade,
                'codigo_postal' => $endereco->codigo_postal,
            ];
        }

        return [
            'id_cliente' => $cliente->getRealId(),
            'nome' => $cliente->getNome(),
            'email' => $cliente->email,
            'telefone' => $cliente->getClienteModel()->telefone ?? null,
            'nif' => $cliente->getClienteModel()->nif ?? null,
            'enderecos' => $enderecos,
        ];
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';

        $params = Yii::$app->getRequest()->getBodyParams();
        $model->load($params, '');

        if (!$model->save()) {
            return [
                'success' => false,
                'errors' => $model->getErrors(),
            ];
        }

        return [
            'success' => true,
            'cliente' => $model,
        ];
    }
public function actionAtualizarPerfil()
{
    $user = Yii::$app->user;

    if ($user->isGuest) {
        Yii::$app->response->statusCode = 401;
        return ['error' => 'Não autenticado.'];
    }

    /** @var \app\modules\api\models\ApiCliente $cliente */
    $apiCliente = $user->identity;
    $realId = $apiCliente->getRealId();

    $model = Cliente::findOne(['id_cliente' => $realId]);

    if (!$model) {
        throw new \yii\web\NotFoundHttpException('Cliente não encontrado.');
    }

    $model->scenario = 'update';

    $params = Yii::$app->getRequest()->getBodyParams();
    $model->load($params, '');

    if (!$model->save()) {
        return [
            'success' => false,
            'errors' => $model->getErrors(),
        ];
    }

    return [
        'success' => true,
        'cliente' => [
            'id_cliente' => $model->id_cliente,
            'nome' => $model->nome,
            'email' => $model->email,
            'telefone' => $model->telefone,
            'nif' => $model->nif,
        ],
    ];
}

    protected function findModel($id)
    {
        $modelClass = $this->modelClass;
        if (($model = $modelClass::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Cliente não encontrado.');
    }

    public function actionOptions()
    {
        Yii::$app->response->statusCode = 200;
        return [];
    }
}
