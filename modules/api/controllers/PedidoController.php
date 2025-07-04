<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\models\Pedido;

class PedidoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // ✅ CORS para permitir o frontend acessar com JWT
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::class,
            'cors' => [
                'Origin' => ['http://localhost:3000'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Max-Age' => 86400,
            ],
        ];

        // ✅ JWT Auth obrigatório para tudo, exceto OPTIONS
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];

        // ✅ Sempre responde JSON
        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    // ✅ Necessário para OPTIONS
    public function actions()
    {
        $actions = parent::actions();
        return $actions;
    }

    // ✅ Ação OPTIONS para preflight
    public function actionOptions($id = null)
    {
        Yii::$app->response->headers->set('Allow', 'GET, POST, PUT, DELETE, OPTIONS');
        Yii::$app->response->statusCode = 200;
    }

    public function actionIndex()
    {
        if (Yii::$app->user->identity->perfil !== 'cliente') {
            throw new ForbiddenHttpException('Apenas clientes podem ver pedidos.');
        }

        $query = Pedido::find()
            ->where(['id_cliente' => Yii::$app->user->identity->id])
            ->with([
                'itempedidos.variacao.produto',
                'metodo',
                'fatura'
            ])
            ->orderBy(['id_pedido' => SORT_DESC]);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 50
            ]
        ]);
    }

    public function actionView($id)
    {
        $pedido = Pedido::find()
            ->where([
                'id_pedido' => $id,
                'id_cliente' => Yii::$app->user->identity->id
            ])
            ->with([
                'itempedidos.variacao.produto',
                'metodo',
                'endereco',
                'envio',
                'fatura'
            ])
            ->one();

        if (!$pedido) {
            throw new NotFoundHttpException('Pedido não encontrado.');
        }

        return $pedido;
    }

    public function actionCreate()
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            throw new ForbiddenHttpException('Autenticação necessária.');
        }

        if (!in_array($user->perfil, ['cliente', 'cliente_profissional'])) {
            throw new ForbiddenHttpException('Apenas clientes podem criar pedidos.');
        }

        $carrinho = \app\models\Carrinho::find()
            ->where(['id_cliente' => $user->id])
            ->with('itemcarrinhos.variacao.produto')
            ->one();

        if (!$carrinho || empty($carrinho->itemcarrinhos)) {
            throw new \yii\web\BadRequestHttpException('Carrinho vazio.');
        }

        $model = new Pedido();
        $model->id_cliente = $user->id;
        $model->data_pedido = date('Y-m-d');
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
        $model->status = 'Pendente';
        $model->total = $carrinho->getTotalFinal();

        $body = Yii::$app->request->post();
        $model->load($body, '');

        // ✅ Verifica se endereço é do cliente
        $enderecoValido = \app\models\Endereco::find()
            ->where(['id_endereco' => $model->id_endereco, 'id_cliente' => $user->id])
            ->exists();

        if (!$enderecoValido) {
            throw new ForbiddenHttpException('Endereço inválido.');
        }

        if ($model->save()) {
            foreach ($carrinho->itemcarrinhos as $item) {
                $itemPedido = new \app\models\Itempedido();
                $itemPedido->id_pedido = $model->id_pedido;
                $itemPedido->quantidade = $item->quantidade;

                $variacao = $item->variacao;
                if (!$variacao && $item->getProdutoRelacionado()) {
                    $produto = $item->getProdutoRelacionado();
                    $variacao = \app\models\Variacaoproduto::find()
                        ->where(['id_produto' => $produto->id_produto])
                        ->one();
                }

                if (!$variacao) {
                    Yii::warning("Item do carrinho #{$item->id_item} sem variação.");
                    continue;
                }

                $itemPedido->id_variacao = $variacao->id_variacao;
                $produto = $variacao->produto;

                $precoBase = $produto ? $produto->preco : 0;
                if ($produto->desconto_base > 0) {
                    $precoBase *= (1 - $produto->desconto_base / 100);
                }
                if ($produto->em_promocao && $produto->percentual_desconto > 0) {
                    $precoBase *= (1 - $produto->percentual_desconto / 100);
                }
                $precoBase = round($precoBase, 2);

                $precoComIva = round($precoBase * 1.23, 2);
                $subtotalComIva = round($precoComIva * $itemPedido->quantidade, 2);

                $descontoAplicado = 0;
                if ($user->perfil === 'cliente_profissional' && $user->desconto_percentual > 0) {
                    $descontoAplicado = $user->desconto_percentual;
                    $precoComIva = round($precoComIva * (1 - $descontoAplicado / 100), 2);
                    $subtotalComIva = round($precoComIva * $itemPedido->quantidade, 2);
                }

                $itemPedido->preco_unitario = $precoBase;
                $itemPedido->preco_com_iva = $precoComIva;
                $itemPedido->subtotal_com_iva = $subtotalComIva;
                $itemPedido->desconto_aplicado = $descontoAplicado;
                $itemPedido->save(false);
            }

            $fatura = new \app\models\Fatura();
            $fatura->id_pedido = $model->id_pedido;
            $fatura->data_emissao = date('Y-m-d H:i:s');
            $fatura->total = $model->total;
            if ($user->perfil === 'cliente_profissional' && $user->desconto_percentual > 0) {
                $fatura->desconto_aplicado = $user->desconto_percentual;
            }
            $fatura->status = 'emitida';
            $fatura->save(false);

            \app\models\Itemcarrinho::deleteAll(['id_carrinho' => $carrinho->id_carrinho]);

            return Pedido::find()
                ->where(['id_pedido' => $model->id_pedido])
                ->with(['itempedidos.variacao.produto', 'metodo', 'endereco', 'envio', 'fatura'])
                ->one();
        } else {
            return $model->errors;
        }
    }
}
