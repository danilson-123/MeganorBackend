<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;

$this->title = 'Pedidos';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="pedido-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
            <?= Html::a('Criar Pedido', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_pedido',
            'data_pedido',
            'status',
            'total',

            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => function ($model) use ($perfil) {
                        return $perfil === 'gerente' || $perfil === 'secretario' ||
                               ($perfil === 'cliente' && $model->id_cliente === Yii::$app->user->identity->id);
                    },
                    'update' => fn() => in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']),
                    'delete' => fn() => in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']),
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to([$action, 'id' => $model->id_pedido]);
                },
            ],
        ],
    ]); ?>
</div>
