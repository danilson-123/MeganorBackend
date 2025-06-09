<?php

namespace app\controllers;

use Yii;
use app\models\Pedido;
use app\models\search\PedidoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use app\models\Itempedido;
use app\models\Variacaoproduto;
use app\models\Produto;


class PedidoController extends Controller
{
    public function behaviors()
{
    return [
        'access' => [
            'class' => AccessControl::class,
            'only' => ['index', 'view', 'create', 'update', 'delete'],
            'rules' => [
                [
                    'allow' => true,
                    'actions' => ['index', 'view', 'create'],
                    'roles' => ['cliente', 'cliente_profissional'],
                ],
                [
                    'allow' => true,
                    'roles' => ['secretario'],
                ],
                [
                    'allow' => true,
                    'roles' => ['gerente'],
                ],
            ],
        ],
        'verbs' => [
            'class' => VerbFilter::class,
            'actions' => [
                'delete' => ['POST'],
            ],
        ],
    ];
}

    public function actionIndex()
{
    $searchModel = new PedidoSearch();
    $perfil = Yii::$app->user->identity->perfil ?? null;

    if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
        $searchModel->id_cliente = Yii::$app->user->identity->id;
    }

    $dataProvider = $searchModel->search($this->request->queryParams);

    return $this->render('index', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
    ]);
}

   public function actionView($id)
{
    $model = $this->findModel($id);
    $perfil = Yii::$app->user->identity->perfil ?? null;

    if (in_array($perfil, ['cliente', 'cliente_profissional']) &&
        $model->id_cliente !== Yii::$app->user->identity->id) {
        throw new ForbiddenHttpException('Você não tem permissão para visualizar este pedido.');
    }

    return $this->render('view', [
        'model' => $model,
    ]);
}

public function actionCreate()
{
    $perfil = Yii::$app->user->identity->perfil ?? null;

    if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
        throw new ForbiddenHttpException('Apenas clientes podem criar pedidos.');
    }


    $idCliente = Yii::$app->user->identity->id;

    // Buscar carrinho com itens do cliente
    $carrinho = \app\models\Carrinho::find()
        ->where(['id_cliente' => $idCliente])
        ->with('itemcarrinhos.variacao.produto')// Correto: usar 'variacao' em vez de 'variacaoproduto'
        ->one();

    if (!$carrinho || empty($carrinho->itemcarrinhos)) {
        Yii::$app->session->setFlash('error', 'Você precisa adicionar produtos ao carrinho antes de criar um pedido.');
        return $this->redirect(['carrinho/index']);
    }

    $model = new Pedido();
    $model->id_cliente = $idCliente;
    $model->data_pedido = date('Y-m-d');
    $model->created_at = date('Y-m-d H:i:s');
    $model->updated_at = date('Y-m-d H:i:s');

    // Calcular total automaticamente
 $model->total = $carrinho->getTotalFinal(); // já inclui IVA + taxa envio


   if ($model->load(Yii::$app->request->post())) {
    // Validação extra: garantir que o endereço pertence ao cliente logado
    $enderecoValido = \app\models\Endereco::find()
        ->where(['id_endereco' => $model->id_endereco, 'id_cliente' => $idCliente])
        ->exists();

    if (!$enderecoValido) {
        Yii::$app->session->setFlash('error', 'Você não pode usar um endereço que não lhe pertence.');
        return $this->redirect(['create']);
    }

    if ($model->save()) {
        // Criar os itens do pedido a partir do carrinho
        foreach ($carrinho->itemcarrinhos as $item) {
            $itemPedido = new \app\models\Itempedido();
            $itemPedido->id_pedido = $model->id_pedido;
            $itemPedido->id_variacao = $item->id_variacao;
            $itemPedido->quantidade = $item->quantidade;
           $precoBase = $item->variacao->produto->preco;
$precoComIva = round($precoBase * 1.23, 2); // Aplica 23% de IVA
$subtotalComIva = round($precoComIva * $item->quantidade, 2);
$descontoAplicado = 0;

$cliente = $model->cliente;
if ($cliente->perfil === 'cliente_profissional' && $cliente->desconto_percentual > 0) {
    $descontoAplicado = $cliente->desconto_percentual;
    $precoComIva = round($precoComIva * (1 - $descontoAplicado / 100), 2);
    $subtotalComIva = round($precoComIva * $item->quantidade, 2);
}

$itemPedido->preco_unitario = $precoBase;
$itemPedido->preco_com_iva = $precoComIva;
$itemPedido->subtotal_com_iva = $subtotalComIva;
$itemPedido->desconto_aplicado = $descontoAplicado;
$itemPedido->save(false);

        }
        // Gerar fatura após criar pedido
        $fatura = new \app\models\Fatura();
        $fatura->id_pedido = $model->id_pedido;
        $fatura->data_emissao = date('Y-m-d H:i:s');
        $fatura->total = $model->total;

        // Verificar se há desconto
        $cliente = $model->cliente;
        if ($cliente && $cliente->perfil === 'cliente_profissional' && $cliente->desconto_percentual > 0) {
        $fatura->desconto_aplicado = $cliente->desconto_percentual;
        }

        $fatura->status = 'emitida';
        $fatura->save(false);
$this->enviarEmailPedido($model->id_pedido);


        \app\models\Itemcarrinho::deleteAll(['id_carrinho' => $carrinho->id_carrinho]);

        return $this->redirect(['view', 'id' => $model->id_pedido]);
    }
}

    return $this->render('create', ['model' => $model]);
}


    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $perfil = Yii::$app->user->identity->perfil;
    
        if ($perfil === 'cliente') {
            throw new ForbiddenHttpException('Clientes não podem atualizar pedidos.');
        }
        //Impede acesso por URL se o status for finalizado
    if (in_array($model->status, ['Entregue', 'Cancelado'])) {
        throw new \yii\web\ForbiddenHttpException('Este pedido não pode mais ser modificado pois está Entregue ou Cancelado.');
    }
    
        $anterior = $model->status;
        $model->updated_at = date('Y-m-d H:i:s');
    
        if ($model->load(Yii::$app->request->post())) {
            // Definindo fluxo
            $fluxo = ['Pendente', 'Confirmado', 'Enviado', 'Entregue'];
            $idxAnterior = array_search($anterior, $fluxo);
            $idxAtual = array_search($model->status, $fluxo);
    
            // Se status atual for "Cancelado", trata separadamente
            if ($model->status === 'Cancelado') {
                if ($anterior !== 'Enviado') {
                    Yii::$app->session->setFlash('error', 'Só é possível cancelar um pedido após ser marcado como Enviado.');
                    return $this->redirect(['update', 'id' => $model->id_pedido]);
                }
            }
    
            // Impede qualquer alteração após Entregue
            if ($anterior === 'Entregue' && $model->status !== 'Entregue') {
                Yii::$app->session->setFlash('error', 'Pedidos entregues não podem ser modificados.');
                return $this->redirect(['update', 'id' => $model->id_pedido]);
            }
    
            // Não permitir salto ou regressão (exceto cancelamento depois de Enviado)
            if ($model->status !== 'Cancelado') {
                if ($idxAtual < $idxAnterior || ($idxAtual - $idxAnterior > 1)) {
                    Yii::$app->session->setFlash('error', 'Transição de status inválida.');
                    return $this->redirect(['update', 'id' => $model->id_pedido]);
                }
            }
    
            // Se for Confirmado, registrar pagamento
            if ($model->status === 'Confirmado') {
                $model->pagamento_confirmado = 1;
                $model->data_confirmacao_pagamento = date('Y-m-d H:i:s');
            }
    
            // Proteger campos contra alterações por funcionário
            $model->total = $model->getOldAttribute('total');
            $model->id_cliente = $model->getOldAttribute('id_cliente');
            $model->id_endereco = $model->getOldAttribute('id_endereco');
            $model->id_metodo = $model->getOldAttribute('id_metodo');
          //  $model->id_envio = $model->getOldAttribute('id_envio');
            $model->data_pedido = $model->getOldAttribute('data_pedido');
    
            if ($model->save()) {

                // Atualizar status da fatura com base no novo status do pedido
              $fatura = \app\models\Fatura::findOne(['id_pedido' => $model->id_pedido]);

              if ($fatura) {
                if ($model->status === 'Confirmado') {
                $fatura->status = 'paga';
              } elseif ($model->status === 'Cancelado') {
                $fatura->status = 'cancelada';
               }
               $fatura->save(false);
                }

                // Criar notificação
                $notificacao = new \app\models\Notificacao();
                $notificacao->titulo = 'Atualização do Pedido';
                $notificacao->mensagem = 'O status do seu pedido foi atualizado para: ' . $model->status . '.';
                $notificacao->tipo = 'encomenda';
                $notificacao->data_envio = date('Y-m-d H:i:s');
                $notificacao->id_cliente = $model->id_cliente;
                $notificacao->id_funcionario = Yii::$app->user->identity->id ?? null;
                $notificacao->id_referencia = $model->id_pedido;
                $notificacao->save(false);
    
                // Enviar e-mail ao cliente
                try {
                    $clienteNome = $model->cliente->nome;
                    $mensagemEmail = "Olá {$clienteNome},\n\n";
                    $mensagemEmail .= "O status do seu pedido foi atualizado para: {$model->status}.\n\n";
                    $mensagemEmail .= "Atenciosamente,\n";
                    $mensagemEmail .= "Meganor";
    
                    Yii::$app->mailer->compose()
                        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor'])
                        ->setTo($model->cliente->email)
                        ->setSubject('Meganor - Atualização do Pedido')
                        ->setTextBody($mensagemEmail)
                        ->send();
                } catch (\Exception $e) {
                    Yii::error('Erro ao enviar email: ' . $e->getMessage());
                }
    
                Yii::$app->session->setFlash('success', 'Pedido atualizado com sucesso.');
                return $this->redirect(['view', 'id' => $model->id_pedido]);
            }
        }

        if (Yii::$app->request->isPjax) {
            return $this->renderPartial('_form', ['model' => $model]);
        }

    
        return $this->render('update', ['model' => $model]);
    }
    
    
    public function actionDelete($id)
{
    if (!in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente'])) {
        throw new ForbiddenHttpException('Apenas secretários ou gerentes podem apagar pedidos.');
    }

    $model = $this->findModel($id);

    if (!$model->delete()) {
        Yii::$app->session->setFlash('error', implode(', ', $model->getFirstErrors()));
    }

    return $this->redirect(['index']);
}

/**
 * Busca segura do modelo Pedido pelo ID.
 * Protege acesso conforme o perfil do usuário autenticado.
 *
 * @param integer $id
 * @return Pedido
 * @throws NotFoundHttpException se o modelo não for encontrado
 * @throws ForbiddenHttpException se o usuário não tiver permissão
 */
protected function findModel($id)
{
    // Otimiza com relações carregadas – evita N+1
    $model = Pedido::find()
        ->with(['cliente', 'metodo', 'envio', 'endereco','itempedidos.variacao.produto' ])
        ->where(['id_pedido' => $id])
        ->one();

    if ($model === null) {
        throw new NotFoundHttpException('O pedido solicitado não foi encontrado.');
    }

    // Restringe acesso para clientes: só podem ver seus próprios pedidos
    if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) &&
    $model->id_cliente !== Yii::$app->user->identity->id) {
    throw new ForbiddenHttpException('Você não tem permissão para visualizar este pedido.');
}

    return $model;
}

protected function enviarEmailPedido($idPedido)
{
    $pedido = Pedido::findOne($idPedido);
    $cliente = $pedido->cliente;
    $itens = Itempedido::find()->where(['id_pedido' => $idPedido])->all();

    $conteudo = "<h2>Olá {$cliente->nome},</h2>";
    $conteudo .= "<p>Obrigado pela sua compra. Seguem os detalhes do seu pedido:</p>";
    $conteudo .= "<ul>";

    foreach ($itens as $item) {
        $variacao = Variacaoproduto::findOne($item->id_variacao);
        $produto = Produto::findOne($variacao->id_produto);
     $imagemUrl = Yii::$app->request->hostInfo . Yii::getAlias('@web') . '/' . str_replace('\\', '/', $produto->imagem);

        $conteudo .= "<li>";
        $conteudo .= "<strong>{$produto->nome}</strong> (Variação: {$variacao->cor})<br>";
        $conteudo .= "Quantidade: {$item->quantidade}<br>";
        $conteudo .= "Preço unitário: €" . number_format($item->preco_com_iva, 2, ',', '.') . "<br>";
        $conteudo .= "<img src='{$imagemUrl}' width='150'/>";
        $conteudo .= "</li><br>";
    }

    $conteudo .= "</ul>";
    $conteudo .= "<p><strong>Total:</strong> €{$pedido->total}</p>";

    Yii::$app->mailer->compose()
        ->setFrom(['suporte@meganor.pt' => 'Meganor'])
        ->setTo($cliente->email)
        ->setSubject("Confirmação do seu pedido #{$pedido->id_pedido}")
        ->setHtmlBody($conteudo)
        ->send();
}
protected function enviarNotificacaoStatus(Pedido $pedido)
{
    $cliente = $pedido->cliente;

    if (!$cliente) {
        return;
    }

    $titulo = 'Atualização do Pedido';
    $mensagem = '';

    switch (strtolower($pedido->status)) {
        case 'confirmado':
            $mensagem = 'Seu pedido foi confirmado com sucesso!';
            break;
        case 'enviado':
            $mensagem = 'Seu pedido foi enviado e está a caminho.';
            break;
        case 'entregue':
            $mensagem = 'Seu pedido foi entregue. Obrigado pela compra!';
            break;
        case 'cancelado':
            $mensagem = 'Seu pedido foi cancelado. Se tiver dúvidas, entre em contato.';
            break;
        default:
            $mensagem = "O status do seu pedido foi atualizado para: {$pedido->status}.";
    }

    //Notificação no sistema (banco de dados)
    $notificacao = new \app\models\Notificacao();
    $notificacao->id_cliente = $cliente->id_cliente;
    $notificacao->id_funcionario = Yii::$app->user->identity->id_funcionario ?? null;
    $notificacao->id_referencia = $pedido->id_pedido;
    $notificacao->titulo = $titulo;
    $notificacao->mensagem = $mensagem;
    $notificacao->tipo = 'encomenda';
    $notificacao->data_envio = date('Y-m-d H:i:s');
    $notificacao->lida = 0;
    $notificacao->save(false); // salvar sem validação

    //Envio de e-mail ao cliente
    $body = "Olá {$cliente->nome},\n\n";
    $body .= "O status do seu pedido foi atualizado para: {$pedido->status}.\n\n";
    $body .= "Atenciosamente,\n";
    $body .= "Meganor";

    Yii::$app->mailer->compose()
        ->setFrom(['estagiomeganor@gmail.com' => 'Meganor']) // remetente nomeado corretamente
        ->setTo($cliente->email)
        ->setSubject("Meganor - Atualização do Pedido")
        ->setTextBody($body)
        ->send();
}

}
