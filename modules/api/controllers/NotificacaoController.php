<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\auth\HttpBearerAuth;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Notificacao;
use app\models\NotificacaoOcultaCliente;

class NotificacaoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Autenticação via token (opcional, pode trocar)
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        return $behaviors;
    }

    // GET /api/notificacoes
   public function actionIndex()
{
    $user = Yii::$app->user->identity;
    $request = Yii::$app->request;
    $status = $request->get('status');

    $query = Notificacao::find()->orderBy(['data_envio' => SORT_DESC]);

    // Filtro por perfil
    if ($user->perfil === 'cliente') {
        $query->where(['id_cliente' => $user->id])
              ->andWhere(['NOT IN', 'id_notificacao', (new \yii\db\Query())
                  ->select('id_notificacao')
                  ->from('notificacao_oculta_cliente')
                  ->where(['id_cliente' => $user->id])
              ]);
    }

    //Filtro por status (lidas ou não lidas)
    if ($status === 'lida') {
        $query->andWhere(['lida' => 1]);
    } elseif ($status === 'nao_lida') {
        $query->andWhere(['lida' => 0]);
    }

    return $query->all();
}


    // DELETE /api/notificacoes/{id}
    public function actionDelete($id)
    {
        $user = Yii::$app->user->identity;
        $notificacao = Notificacao::findOne($id);

        if (!$notificacao) {
            throw new NotFoundHttpException("Notificação não encontrada.");
        }

        if ($user->perfil !== 'cliente') {
            throw new ForbiddenHttpException("Apenas clientes podem ocultar notificações via API.");
        }

        if ($notificacao->id_cliente != $user->id) {
            throw new ForbiddenHttpException("Você não tem permissão para ocultar esta notificação.");
        }

        $jaOcultada = NotificacaoOcultaCliente::find()
            ->where([
                'id_notificacao' => $notificacao->id_notificacao,
                'id_cliente' => $user->id,
            ])
            ->exists();

        if (!$jaOcultada) {
            $registro = new NotificacaoOcultaCliente([
                'id_notificacao' => $notificacao->id_notificacao,
                'id_cliente' => $user->id,
            ]);
            $registro->save(false);
        }

        return ['message' => 'Notificação ocultada com sucesso.'];
    }

    public function actionOcultarVarias()
{
    $user = Yii::$app->user->identity;
    $ids = Yii::$app->request->post('ids');

    if ($user->perfil !== 'cliente') {
        throw new ForbiddenHttpException('Apenas clientes podem ocultar notificações.');
    }

    if (!is_array($ids)) {
        throw new \yii\web\BadRequestHttpException('A lista de IDs deve ser um array.');
    }

    $ocultadas = 0;

    foreach ($ids as $id) {
        $notificacao = Notificacao::findOne([
            'id_notificacao' => $id,
            'id_cliente' => $user->id,
        ]);

        if (!$notificacao) {
            continue; // ignora se não for do cliente
        }

        $jaOcultada = \app\models\NotificacaoOcultaCliente::find()
            ->where(['id_notificacao' => $id, 'id_cliente' => $user->id])
            ->exists();

        if (!$jaOcultada) {
            $registro = new \app\models\NotificacaoOcultaCliente([
                'id_notificacao' => $id,
                'id_cliente' => $user->id,
            ]);
            if ($registro->save(false)) {
                $ocultadas++;
            }
        }
    }

    return ['message' => "$ocultadas notificações ocultadas com sucesso."];
}

}
