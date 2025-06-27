<?php

namespace app\modules\api\controllers;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;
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

        return $behaviors;
    }

    public function actions()
{
    $actions = parent::actions();
  unset($actions['create'], $actions['delete']);
    return $actions;
}


  public function checkAccess($action, $model = null, $params = [])
{
    if (in_array($action, ['view', 'update', 'index'])) {
        $userId = Yii::$app->user->identity->id ?? null;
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


    /**
     * Criação de conta (pública)
     */
   public function actionCreate()
{
    $model = new Cliente();
    $data = Yii::$app->request->post();

    // Atribuição manual (evita falha silenciosa do load())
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
    $model->ultimo_acesso = null;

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

}
