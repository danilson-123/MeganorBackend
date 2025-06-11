<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Carrinho $model */

$this->title = 'Carrinho #' . $model->id_carrinho;
$this->params['breadcrumbs'][] = ['label' => 'Carrinhos', 'url' => Url::to(['carrinho/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="carrinho-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <h3>Itens no Carrinho:</h3>
<ul>
    <?php foreach ($model->itemcarrinhos as $item): ?>
        <li>
            <?= Html::encode($item->variacao->produto->nome ?? 'Produto indefinido') ?>
            (<?= Html::encode($item->quantidade) ?> unidades)
        </li>
    <?php endforeach; ?>
</ul>

<table class="table table-bordered mt-4">
    <tr>
        <th>Subtotal (com IVA):</th>
        <td>€ <?= number_format($model->totalComIva, 2, ',', '.') ?></td>
    </tr>

    <?php if (
        $model->cliente &&
        $model->cliente->perfil === 'cliente_profissional' &&
        $model->cliente->desconto_percentual > 0
    ): ?>
    <tr>
        <th>Desconto (<?= $model->cliente->desconto_percentual ?>%):</th>
        <td>- € <?= number_format(($model->cliente->desconto_percentual / 100) * $model->totalComIva, 2, ',', '.') ?></td>
    </tr>
    <?php endif; ?>

    <tr>
        <th>Taxa de envio (<?= number_format($model->pesoTotal, 2, ',', '.') ?> kg):</th>
        <td>€ <?= number_format($model->taxaEnvio, 2, ',', '.') ?></td>
    </tr>
    <tr>
        <th>Total final:</th>
        <td><strong>€ <?= number_format($model->totalFinal, 2, ',', '.') ?></strong></td>
    </tr>
</table>




    <!-- Nenhuma ação (update/delete) disponível -->

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_carrinho',
        [
            'label' => 'Cliente',
            'value' => $model->cliente->nome ?? '(Cliente não informado)',
        ],
        'created_at',
        'updated_at',
    ],
]) ?>


</div>
