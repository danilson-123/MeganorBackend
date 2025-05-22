<?php
use yii\helpers\Html;

$logoPath = Yii::getAlias('@webroot') . '/images/meganor-logo.webp';
?>

<div style="text-align: center; margin-bottom: 20px;">
    <img src="file://<?= $logoPath ?>" width="180" alt="Meganor Logo">
</div>

<h2 style="text-align: center;">Relatório de Pedidos</h2>

<?php foreach ($pedidos as $pedido): ?>
    <hr style="margin: 30px 0;">
    <h3>Pedido #<?= Html::encode($pedido->id_pedido) ?></h3>

    <table width="100%" style="font-size: 12px; margin-bottom: 15px;">
        <tr>
            <td><strong>Cliente:</strong> <?= Html::encode($pedido->cliente->nome ?? '-') ?></td>
            <td><strong>Data:</strong> <?= Yii::$app->formatter->asDatetime($pedido->data_pedido, 'php:d/m/Y H:i') ?></td>
        </tr>
        <tr>
            <td><strong>Status:</strong> <?= Html::encode(ucfirst($pedido->status)) ?></td>
            <td><strong>Pagamento Confirmado:</strong> <?= $pedido->pagamento_confirmado ? 'Sim' : 'Não' ?></td>
        </tr>
        <tr>
            <td><strong>Data Confirmação Pagamento:</strong>
                <?= $pedido->data_confirmacao_pagamento
                    ? Yii::$app->formatter->asDatetime($pedido->data_confirmacao_pagamento)
                    : '(não definido)' ?>
            </td>
            <td><strong>Método de Pagamento:</strong> <?= Html::encode($pedido->metodo->nome ?? '-') ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Endereço:</strong>
                <?= Html::encode(($pedido->endereco->rua ?? '-') . ', ' . ($pedido->endereco->cidade ?? '') . ' - ' . ($pedido->endereco->codigo_postal ?? '')) ?>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>Envio:</strong> <?= Html::encode($pedido->envio->nome ?? '-') ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Total (€):</strong> <b><?= number_format($pedido->total, 2, ',', '.') ?></b></td>
        </tr>
    </table>

    <h4>Itens do Pedido</h4>
    <table border="1" width="100%" cellpadding="5" cellspacing="0" style="border-collapse: collapse; font-size: 11px;">
        <thead style="background-color: #f2f2f2;">
            <tr>
                <th>Produto</th>
                <th>Variação</th>
                <th>Quantidade</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($pedido->itempedidos as $item): ?>
            <tr>
                <td><?= Html::encode($item->variacao->produto->nome ?? '-') ?></td>
                <td><?= Html::encode(($item->variacao->cor ?? '-') . ' / ' . ($item->variacao->tamanho ?? '-')) ?></td>
                <td><?= Html::encode($item->quantidade) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endforeach; ?>
