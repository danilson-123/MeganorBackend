<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Pedido #' . $model->id_pedido;
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="pedido-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-12">
                <h2 class="text-uppercase fw-bold" style="color: #000;">
                    <?= Html::encode($this->title) ?>
                </h2>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>Cliente:</th>
                        <td><?= Html::encode($model->cliente->nome ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Data do Pedido:</th>
                        <td><?= Yii::$app->formatter->asDatetime($model->data_pedido) ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><?= Html::encode($model->status ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Total:</th>
                        <td><strong>€ <?= number_format($model->total, 2, ',', '.') ?></strong></td>
                    </tr>
                    <tr>
                        <th>Pagamento Confirmado:</th>
                        <td><?= $model->pagamento_confirmado ? 'Sim' : 'Não' ?></td>
                    </tr>
                    <tr>
                        <th>Data Confirmação Pagamento:</th>
                        <td>
                            <?= $model->data_confirmacao_pagamento
                                ? Yii::$app->formatter->asDatetime($model->data_confirmacao_pagamento)
                                : '<span class="text-danger">Pagamento por Confirmar, Verefica o status</span>' ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Método de Pagamento:</th>
                        <td><?= Html::encode($model->metodo->nome ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Endereço:</th>
                        <td>
                            <?= Html::encode(
                                ($model->endereco->rua ?? '-') .
                                ($model->endereco ? ', ' . $model->endereco->cidade . ' - ' . $model->endereco->codigo_postal : '')
                            ) ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Envio:</th>
                        <td><?= Html::encode($model->envio->nome ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th>Criado em:</th>
                        <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                    </tr>
                    <tr>
                        <th>Atualizado em:</th>
                        <td><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></td>
                    </tr>
                </table>

                <!-- Seção Itens do Pedido -->
                <hr class="my-4">
                <h4 class="text-uppercase fw-bold mb-3">Itens do Pedido</h4>

               <table class="table table-bordered table-hover shadow-sm">
    <thead class="table-light">
        <tr>
            <th>Produto</th>
            <th>Variação</th>
            <th>Quantidade</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($model->itempedidos as $item): ?>
            <tr>
                <td><?= Html::encode($item->produto->nome ?? 'produto null') ?></td>
                <td><?= Html::encode(($item->variacao->cor ?? '-') . ' / ' . ($item->variacao->tamanho ?? '-')) ?></td>
                <td><?= Html::encode($item->quantidade) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

                <div class="text-center mt-4">
                <?php if (in_array($perfil, ['secretario', 'gerente']) && !in_array($model->status, ['Entregue', 'Cancelado'])): ?>
    <?= Html::a('Atualizar Pedido', ['update', 'id' => $model->id_pedido], ['class' => 'btn btn-primary px-4 py-2 fw-bold me-2']) ?>
<?php endif; ?>



                    <?= Html::a('Voltar à Lista', ['index'], ['class' => 'btn btn-secondary px-4 py-2 fw-bold']) ?>

                  <?php if ($model->fatura): ?>
    <div class="text-center my-3">
       <?= Html::a('Ver Fatura', ['fatura/view-pdf', 'id' => $model->fatura->id_fatura], [
    'class' => 'btn btn-outline-dark fw-bold px-4 py-2',
    'target' => '_blank',
    'data-pjax' => '0' // ← Adiciona isto!
]) ?>
    </div>
<?php endif; ?>


                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    width: 250px;
    color: #000;
    font-weight: bold;
}

.table td {
    color: #333;
}
</style>
