<?php
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Fatura $model */

$this->title = 'Fatura';
$pedido = $model->pedido;
$cliente = $pedido->cliente;
$itens = $pedido->itempedidos;

$totalFinal = $model->total;
$subtotal = 0;
$taxaEnvio = $pedido->getTaxaEnvio();
$desconto = $model->desconto_aplicado;

// Caminho absoluto com file:// para mPDF
$logoPath = 'file://' . Yii::getAlias('@webroot/images/meganor-logo.webp');
?>

<style>
* {
    page-break-inside: avoid;
}

body {
    font-family: Arial, sans-serif;
    font-size: 12px;
    color: #333;
    padding: 10px 20px;
    margin: 0;
}

.logo {
    float: right;
    height: 30px;
    margin-top: 5px;
}

.titulo {
    font-size: 18px;
    margin-top: 40px;
    margin-bottom: 15px;
    color: #d62828;
    font-weight: bold;
    text-align: left;
}

.section {
    margin-top: 25px;
}

.section h2 {
    color: #d62828;
    border-bottom: 1px solid #d62828;
    padding-bottom: 4px;
    margin-bottom: 10px;
    font-size: 14px;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 12px;
    font-size: 12px;
}

.table th {
    background-color: #f1f1f1;
    border: 1px solid #ccc;
    padding: 6px;
}

.table td {
    border: 1px solid #ccc;
    padding: 6px;
}

.total {
    text-align: right;
    margin-top: 15px;
    font-size: 13px;
    font-weight: bold;
    line-height: 1.6;
}

.total strong {
    color: #d62828;
    font-size: 14px;
}

.footer {
    margin-top: 25px;
    font-size: 10px;
    text-align: center;
    color: #777;
    border-top: 1px solid #ccc;
    padding-top: 6px;
}
</style>

<img src="<?= $logoPath ?>" class="logo">
<h1 class="titulo">Fatura da Compra</h1>

<!-- Dados Básicos -->
<div class="section">
    <p><strong>Fatura</strong> <?= $model->id_fatura ?></p>
    <p><strong>Data de Emissão:</strong> <?= Yii::$app->formatter->asDatetime($model->data_emissao) ?></p>
    <p><strong>Status:</strong> <?= ucfirst($model->status) ?></p>
</div>

<!-- Informação da Empresa e do Cliente -->
<div class="section" style="display: flex; justify-content: space-between;">
    <div style="width: 48%;">
        <h2>Informação da Empresa</h2>
        <p><strong>Empresa:</strong> Meganor.pt</p>
        <p><strong>Morada:</strong> Rua Exemplo 123, Bragança</p>
        <p><strong>Email:</strong> comercial@meganor.pt</p>
        <p><strong>Telefone:</strong> +351 912 345 678</p>
    </div>
   <div style="width: 48%;">
    <h2>Informação do Cliente</h2>
    <p><strong>Nome:</strong> <?= Html::encode($cliente->nome) ?></p>
    <p><strong>Email:</strong> <?= Html::encode($cliente->email) ?></p>
    <?php if (!empty($cliente->nif)): ?>
        <p><strong>NIF:</strong> <?= Html::encode($cliente->nif) ?></p>
    <?php endif; ?>
    <p><strong>Telefone:</strong> <?= Html::encode($cliente->telefone) ?></p>
     <?php if ($pedido->endereco): ?>
    <p><strong>Endereço de Entrega:</strong> 
        <?= Html::encode($pedido->endereco->rua) ?>,
        <?= Html::encode($pedido->endereco->codigo_postal) ?> 
        <?= Html::encode($pedido->endereco->cidade) ?>,
        <?= Html::encode($pedido->endereco->pais) ?>
    </p>
<?php endif; ?>

</div>


</div>

<!-- Detalhes do Pedido -->
<div class="section">
    <h2>Detalhes do Pedido</h2>
    <p><strong>ID do Pedido:</strong> <?= $pedido->id_pedido ?></p>
    <p><strong>Data do Pedido:</strong> <?= Yii::$app->formatter->asDate($pedido->data_pedido) ?></p>

    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Produto</th>
                <th>Variação</th>
                <th>Quantidade</th>
                <th>Subtotal (c/ IVA)</th>
            </tr>
        </thead>
        <tbody>
<?php $i = 1; foreach ($itens as $item): 
    $subtotalLinha = $item->subtotal_com_iva; 
    $subtotal += $subtotalLinha;
?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= Html::encode($item->variacao->produto->nome ?? '-') ?></td>
    <td><?= Html::encode(($item->variacao->cor ?? '-') . ' / ' . ($item->variacao->tamanho ?? '-')) ?></td>
    <td><?= Html::encode($item->quantidade) ?></td>
    <td>€ <?= number_format($subtotalLinha, 2, ',', '.') ?></td>
</tr>
<?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Totais -->
<div class="total">
    Subtotal: € <?= number_format($subtotal, 2, ',', '.') ?><br>
    Taxa de Envio: € <?= number_format($taxaEnvio, 2, ',', '.') ?><br>
    <?php if ($desconto > 0): ?>
        Desconto: <?= number_format($desconto, 2) ?>%<br>
    <?php endif; ?>
    <strong>Total Final: € <?= number_format($totalFinal, 2, ',', '.') ?></strong>
</div>

<!-- Rodapé -->
<div class="footer">
    Obrigado por comprar na Meganor.pt <br>
    Documento gerado automaticamente – válido sem assinatura.
</div>
