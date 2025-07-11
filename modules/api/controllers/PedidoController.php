<?php

namespace app\modules\api\controllers;

use Yii;
use yii\rest\Controller;
use yii\data\ActiveDataProvider;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBearerAuth;
use app\modules\api\models\ApiCliente;
use app\models\Pedido;

class PedidoController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();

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

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];

        $behaviors['contentNegotiator']['formats']['application/json'] = \yii\web\Response::FORMAT_JSON;

        return $behaviors;
    }

    public function actions()
    {
        return parent::actions();
    }

    public function actionOptions($id = null)
    {
        Yii::$app->response->headers->set('Allow', 'GET, POST, PUT, DELETE, OPTIONS');
        Yii::$app->response->statusCode = 200;
    }

   public function actionIndex()
{
    /** @var ApiCliente $cliente */
    $cliente = Yii::$app->user->identity;

    if (!$cliente || !in_array($cliente->perfil, ['cliente', 'cliente_profissional'])) {
        throw new ForbiddenHttpException('Apenas clientes podem ver pedidos.');
    }

    $query = Pedido::find()
        ->where(['id_cliente' => $cliente->getRealId()])
        ->with([
            'itempedidos.variacao.produto',
            'itempedidos.variacao.avaliacaos',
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
    /** @var ApiCliente $cliente */
    $cliente = Yii::$app->user->identity;

    $pedido = Pedido::find()
        ->where([
            'id_pedido' => $id,
            'id_cliente' => $cliente->getRealId()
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

    $data = $pedido->toArray([], [
        'itempedidos.variacao.produto',
        'metodo',
        'endereco',
        'envio',
        'fatura'
    ]);

    if ($pedido->fatura) {
        $data['fatura']['pdf_url'] = $pedido->fatura->pdfUrl;
    }

    return $data;
}


   public function actionCreate()
{
    /** @var ApiCliente $cliente */
    $cliente = Yii::$app->user->identity;

    if (!$cliente) {
        throw new ForbiddenHttpException('Autenticação necessária.');
    }

    if (!in_array($cliente->perfil, ['cliente', 'cliente_profissional'])) {
        throw new ForbiddenHttpException('Apenas clientes podem criar pedidos.');
    }

    $carrinho = \app\models\Carrinho::find()
        ->where(['id_cliente' => $cliente->getRealId()])
        ->with('itemcarrinhos.variacao.produto')
        ->one();

    if (!$carrinho || empty($carrinho->itemcarrinhos)) {
        throw new \yii\web\BadRequestHttpException('Carrinho vazio.');
    }

    $model = new Pedido();
    $model->id_cliente = $cliente->getRealId();
    $model->data_pedido = date('Y-m-d');
    $model->created_at = date('Y-m-d H:i:s');
    $model->updated_at = date('Y-m-d H:i:s');
    $model->status = 'Pendente';
    $model->total = $carrinho->getTotalFinal();

    $body = Yii::$app->request->post();
    $model->load($body, '');

    // ✅ Atualiza NIF apenas se for diferente do que já existe
    if (!empty($body['nif'])) {
        $novoNif = trim($body['nif']);
        if (preg_match('/^[0-9]{9,}$/', $novoNif)) {
            if ($cliente->nif !== $novoNif) {
                $clienteModel = $cliente->getClienteModel();
                $clienteModel->nif = $novoNif;
                if (!$clienteModel->save()) {
                    Yii::error("Erro ao atualizar NIF do cliente ID {$cliente->getRealId()}: " . json_encode($clienteModel->errors));
                }
            }
        } else {
            throw new \yii\web\BadRequestHttpException('NIF inválido. Deve conter pelo menos 9 dígitos.');
        }
    }

    $enderecoValido = \app\models\Endereco::find()
        ->where(['id_endereco' => $model->id_endereco, 'id_cliente' => $cliente->getRealId()])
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
            if ($cliente->perfil === 'cliente_profissional' && $cliente->desconto_percentual > 0) {
                $descontoAplicado = $cliente->desconto_percentual;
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
        if ($cliente->perfil === 'cliente_profissional' && $cliente->desconto_percentual > 0) {
            $fatura->desconto_aplicado = $cliente->desconto_percentual;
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

    public function actionConfirmarPagamento($id)
    {
        /** @var ApiCliente $cliente */
        $cliente = Yii::$app->user->identity;

        $pedido = Pedido::find()
            ->where([
                'id_pedido' => $id,
                'id_cliente' => $cliente->getRealId()
            ])
            ->one();

        if (!$pedido) {
            throw new NotFoundHttpException('Pedido não encontrado.');
        }

        $pedido->pagamento_confirmado = 1;
        $pedido->status = 'Confirmado';
        $pedido->data_confirmacao_pagamento = date('Y-m-d H:i:s');
        $pedido->save(false);

        return [
            'success' => true,
            'mensagem' => 'Pagamento confirmado com sucesso.'
        ];
    }
}
