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

<div class="pedido-index container">

    <!-- Título -->
    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
    <?= Html::encode($this->title) ?>
</h1>

    <!-- Filtros -->
    <div class="card card-body mb-4 border border-dark shadow-sm" id="filtros-container">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-4">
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
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-pedido-grid', 'enablePushState' => false]); ?>

    <div class="table-responsive shadow-sm border border-dark rounded">
      <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => null,
    'layout' => "{items}",
    'options' => ['class' => 'table-responsive shadow-sm border border-dark rounded'],
    'tableOptions' => [
        'class' => 'table table-striped table-bordered table-hover align-middle',
    ],
  'headerRowOptions' => ['class' => 'table-dark text-white text-center'],
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        [
            'attribute' => 'id_pedido',
            'label' => 'ID',
            'contentOptions' => ['style' => 'font-weight: bold;'],
        ],
        [
            'label' => 'Cliente',
            'value' => fn($model) => $model->cliente->nome ?? '-',
            'contentOptions' => ['style' => 'white-space: nowrap;'],
        ],
        [
            'attribute' => 'data_pedido',
            'format' => ['datetime', 'php:d/m/Y H:i'],
            'contentOptions' => ['style' => 'white-space: nowrap;'],
        ],
        [
            'attribute' => 'status',
            'format' => 'html',
            'value' => function ($model) {
                $cores = [
                    'Pendente' => 'warning',
                    'Confirmado' => 'info',
                    'Enviado' => 'primary',
                    'Entregue' => 'success',
                    'Cancelado' => 'danger',
                ];
                $classe = $cores[$model->status] ?? 'secondary';
                return "<span class='badge bg-$classe'>{$model->status}</span>";
            },
            'contentOptions' => ['style' => 'text-align: center; font-weight: bold;'],
        ],
        [
            'attribute' => 'total',
            'format' => ['currency', 'EUR'],
            'contentOptions' => ['style' => 'font-weight: bold; text-align: right;'],
        ],
        [
            'class' => \yii\grid\ActionColumn::class,
            'template' => '{view}',
            'visibleButtons' => ['view' => fn() => in_array($perfil, ['gerente', 'secretario'])],
            'buttons' => [
                'view' => fn($url, $model) => Html::a('Ver', $url, [
                    'class' => 'btn btn-sm btn-ver',
                ]),
            ],
            'urlCreator' => fn($action, $model) => Url::to(['pedido/view', 'id' => $model->id_pedido]),
        ],
    ],
]) ?>
 ?>

    </div>

    
<div class="d-flex justify-content-center mt-4">
    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledPageCssClass' => 'disabled',
        'activePageCssClass' => 'active',
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ]) ?>
</div>

    <?php Pjax::end(); ?>
</div>

<!-- Estilo -->
<style>
    
    .pagination {
    justify-content: center;
    gap: 0.5rem;
}

.page-link {
    color: #dc3545;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 6px 12px;
    font-weight: bold;
}

.page-item.active .page-link {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}
.btn-criar {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: 2px solid black;
    padding: 10px 20px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}
.btn-criar:hover {
    background-color: #c82333;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-ver {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: 2px solid black;
    padding: 4px 10px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
    text-decoration: none;
}

.btn-ver:hover {
    background-color: #c82333;
    color: white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

.table thead {
    background-color: #f8f9fa;
    font-weight: bold;
}

.table th, .table td {
    vertical-align: middle !important;
}

#filtros-container select {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 6px 10px;
    transition: 0.3s ease;
}
#filtros-container select:focus,
#filtros-container select:hover {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.table thead th a {
    color:  #ffffff !important;        /* cor preta */
    text-decoration: none !important; /* remove sublinhado */
    font-weight: bold;
}

.table thead th a:hover {
    color: #ffffff !important;        /* mantém preto no hover */
    text-decoration: none !important;
     font-weight: bold;
}  

/* Aplica fundo escuro ao cabeçalho */
.grid-dark-header thead {
    background-color: #212529 !important;
}

/* Garante que todos os textos nos <th> sejam brancos */
.grid-dark-header thead th {
    color: #ffffff !important;
    font-weight: bold;
    text-align: center;
    vertical-align: middle;
}

/* Garante que os links <a> dentro dos <th> também fiquem brancos */
.grid-dark-header thead th a {
    color: #ffffff !important;
    text-decoration: none;
}

/* Evita mudança de cor ao passar o mouse */
.grid-dark-header thead th a:hover {
    color: #f8f9fa !important;
    text-decoration: none;
}


</style>
