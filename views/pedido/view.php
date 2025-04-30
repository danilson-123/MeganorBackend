<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = 'Pedido #' . $model->id_pedido;
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="pedido-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_pedido], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_pedido], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Deseja excluir este pedido?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            //'id_pedido',
            'id_cliente',
            'data_pedido',
            'status',
            'total',
            'id_endereco',
            'id_metodo',
            'id_envio',
            'pagamento_confirmado',
            'data_confirmacao_pagamento',
            'created_at',
            'updated_at',
            [
                'label' => 'Nome do Cliente',
                'value' => $model->cliente->nome ?? '---',
            ],
            [
                'label' => 'Método de Pagamento',
                'value' => $model->metodo->nome ?? '---',
            ],
            
        ],
    ]) ?>
</div>
