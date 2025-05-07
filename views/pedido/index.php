<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Pedidos';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="pedido-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
        <?= Html::a('Criar Pedido', Url::to(['pedido/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <div class="card card-body mb-3">
    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
    ]); ?>

    <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
        '' => 'Todos',
        'hoje' => 'Data de Hoje',
        'ultimos_7' => 'Últimos 7 dias',
        'ultimos_30' => 'Últimos 30 dias',
        'Pendente' => 'Status: Pendente',
        'Confirmado' => 'Status: Confirmado',
        'Enviado' => 'Status: Enviado',
        'Entregue' => 'Status: Entregue',
        'Cancelado' => 'Status: Cancelado',
    ], ['prompt' => 'Escolha'])->label('Filtro Geral') ?>

    <div class="form-group mt-2">
        <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::begin(['id' => 'pjax-pedido-grid', 'enablePushState' => false]); ?>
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
                'urlCreator' => function ($action, $model) {
    $rotas = [
        'view' => 'pedido/' . $model->id_pedido,
        'update' => 'pedido/atualizar',
        'delete' => 'pedido/remover',
    ];
    return Url::to([$rotas[$action] ?? $action, 'id' => $model->id_pedido]);
},
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
