<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;

$this->title = 'Itens do Pedido';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="itempedido-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil !== 'cliente'): ?>
        <p><?= Html::a('Criar Item', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_item',
            'id_pedido',
            'id_variacao',
            'quantidade',
            'preco_unitario',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => fn($model) => true,
                    'update' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                    'delete' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                ],
                'urlCreator' => fn($action, $model) => Url::to([$action, 'id' => $model->id_item]),
            ],
        ],
    ]); ?>
</div>
