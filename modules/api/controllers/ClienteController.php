<?php

namespace app\modules\api\controllers;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use app\models\Cliente;

class ClienteController extends ActiveController
{
    public $modelClass = 'app\models\Cliente';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Autenticação via Bearer Token, exceto no create
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['create'],
        ];

        // JSON como formato padrão de resposta
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();

        // Desabilita a ação delete
        unset($actions['delete']);

        return $actions;
    }

    /**
     * Verifica se o cliente autenticado pode acessar o recurso.
     */
    public function checkAccess($action, $model = null, $params = [])
    {
        if (in_array($action, ['view', 'update', 'index'])) {
            $userId = Yii::$app->user->identity->id ?? null;
            $perfil = Yii::$app->user->identity->perfil ?? null;

            if ($perfil !== 'cliente') {
                throw new ForbiddenHttpException('Apenas clientes autenticados podem acessar.');
            }

            if ($model !== null && $model->id_cliente != $userId) {
                throw new ForbiddenHttpException('Você só pode acessar os seus próprios dados.');
            }

            // Para o index, retorna só o próprio registro
            if ($action === 'index') {
                throw new ForbiddenHttpException('Você não tem permissão para listar os clientes.');
            }
        }
    }

    /**
     * Criação de conta (aberta a visitantes)
     */
    public function actionCreate()
    {
        $model = new Cliente();

        $model->load(Yii::$app->request->post(), '');

        $model->setPassword($model->senha);
        $model->data_registo = date('Y-m-d');
        $model->ativo = 1;
        $model->ultimo_acesso = null;

        if ($model->save()) {
            return [
                'success' => true,
                'message' => 'Conta criada com sucesso.',
                'cliente_id' => $model->id_cliente,
            ];
        }

        return [
            'success' => false,
            'errors' => $model->getErrors(),
        ];
    }
}
