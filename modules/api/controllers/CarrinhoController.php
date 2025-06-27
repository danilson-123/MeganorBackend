<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\ContentNegotiator;
use yii\web\Response;
use yii\rest\OptionsAction;
use app\models\Carrinho;

class CarrinhoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // Forçar sempre JSON
        $behaviors['contentNegotiator'] = [
            'class'   => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        // Autenticação via Bearer, mas opcional para index e options
        $auth = [
            'class'    => HttpBearerAuth::class,
            'optional' => ['index', 'options'],
        ];

        // Substitua o behavior antigo (que usava 'except' => ['index', 'options'])
        $behaviors['authenticator'] = $auth;

        return $behaviors;
    }

    /**
     * Permite o método OPTIONS (necessário para CORS)
     */
    public function actions()
    {
        return [
            'options' => [
                'class' => OptionsAction::class,
            ],
        ];
    }

    /**
     * Retorna o carrinho do cliente autenticado ou anônimo com itens.
     */
    public function actionIndex()
    {
        $request = Yii::$app->request;
        $idTemp = $request->headers->get('X-TEMP-ID');

        // Prioridade para o carrinho temporário (cliente anônimo)
        if ($idTemp) {
            $carrinho = Carrinho::find()
                ->where(['id_temp' => $idTemp])
                ->with(['itemcarrinhos.variacao.produto'])
                ->one();

            if ($carrinho) {
                return $carrinho;
            }
        }

        // Se não houver carrinho temporário e o utilizador estiver autenticado, buscar o carrinho do utilizador
        if (!Yii::$app->user->isGuest) {
            $clienteId = Yii::$app->user->identity->id;
            $perfil = Yii::$app->user->identity->perfil; // Recupera o perfil do utilizador

            Yii::info("Buscando carrinho para o cliente com ID: $clienteId e perfil: $perfil");

            // Busca o carrinho do cliente (tanto para clientes normais quanto profissionais)
            $carrinho = Carrinho::find()
                ->where(['id_cliente' => $clienteId])
                ->with(['itemcarrinhos.variacao.produto'])
                ->one();

            if ($carrinho) {
                Yii::info("Carrinho encontrado para o cliente com ID: $clienteId");
                return $carrinho;
            }

            // Se o cliente não tiver carrinho, cria um novo carrinho
            $carrinho = new Carrinho();
            $carrinho->id_cliente = $clienteId;

            // Lógica específica para cliente normal ou profissional
            if ($perfil === 'cliente') {
                // Lógica para cliente normal
                Yii::info("Criando carrinho para cliente normal.");
            } elseif ($perfil === 'cliente_profissional') {
                // Lógica para cliente profissional
                Yii::info("Criando carrinho para cliente profissional.");
            }

            $carrinho->save(false);

            return $carrinho;
        }

        // Se não houver carrinho para o cliente anônimo ou autenticado, retorna um carrinho vazio
        return [
            'itens' => [],
            'total' => 0,
            'totalComIva' => 0,
            'taxaEnvio' => 0,
            'totalFinal' => 0,
        ];
    }

    /**
     * Busca o carrinho com o ID fornecido.
     * 
     * @param int $id
     * @return Carrinho
     * @throws NotFoundHttpException
     */
    protected function findCarrinho($id)
    {
        $carrinho = Carrinho::find()
            ->where(['id_carrinho' => $id])
            ->with(['cliente', 'itemcarrinhos.variacao.produto'])
            ->one();

        if (!$carrinho) {
            throw new NotFoundHttpException('Carrinho não encontrado.');
        }

        // Restrição: cliente só acessa o próprio carrinho
        if (Yii::$app->user->identity->id !== $carrinho->id_cliente) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar este carrinho.');
        }

        return $carrinho;
    }
}
