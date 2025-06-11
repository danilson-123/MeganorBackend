<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = "Item #{$model->id_item}";
$this->params['breadcrumbs'][] = ['label' => 'Itens', 'url' => Url::to(['itempedido/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="itempedido-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', Url::to(['itempedido/atualizar', 'id' => $model->id_item]), ['class' => 'btn btn-primary']) ?>
       <?= Html::a('Excluir', Url::to(['itempedido/remover', 'id' => $model->id_item]), [
     'class' => 'btn btn-danger',
     'data' => ['confirm' => 'Deseja excluir este item?', 'method' => 'post'],
     ]) ?>

        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_item',
            'quantidade',
            'preco_unitario',
            [
                'label' => 'Cliente',
                'value' => $model->pedido->cliente->nome ?? 'N/D',
            ],
            [
                'label' => 'Produto',
                'value' => $model->variacao->produto->nome ?? 'N/D',
            ],
            [
                'label' => 'Pedido ID',
                'value' => $model->pedido->id_pedido ?? 'N/D',
            ],
            [
                'label' => 'Variação',
                'value' => $model->variacao->id_variacao ?? 'N/D',
            ],
        ],
    ]) ?>
</div>
