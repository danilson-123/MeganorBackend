<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use app\models\Cliente;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Clientes';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="cliente-index container">

    <!-- Título centralizado -->
    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <!-- Botão hambúrguer (mobile) -->
    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>

    <!-- Filtros -->
    <div id="filtros-container" class="card card-body mb-4 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
    <div class="col-md-3">
        <?= $form->field($searchModel, 'id_cliente')->input('number')->label('ID do Cliente') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'filtroAvancado')->dropDownList([
            '' => 'Todos os Clientes',
            'ativos' => 'Clientes Ativos',
            'inativos' => 'Clientes Inativos',
            'mais_compras' => 'Clientes com Mais Compras',
            'enviaram_mensagem' => 'Clientes que Enviaram Mensagem',
        ], ['prompt' => 'Escolha'])->label('Filtro Avançado') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_registo_inicio')->input('date')->label('Registo De:') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_registo_fim')->input('date')->label('Registo Até:') ?>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <?= $form->field($searchModel, 'ultimo_acesso_inicio')->input('date')->label('Último Acesso De:') ?>
    </div>
    <div class="col-md-3">
        <?= $form->field($searchModel, 'ultimo_acesso_fim')->input('date')->label('Último Acesso Até:') ?>
    </div>
</div>


        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Tabela -->
    <?php Pjax::begin(['id' => 'pjax-cliente-grid']); ?>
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
                    'attribute' => 'id_cliente',
                    'label' => 'ID',
                    'contentOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'nome',
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'attribute' => 'email',
                    'format' => 'email',
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'label' => 'Telefone / Endereço',
                    'format' => 'raw',
                    'value' => function ($model) {
                        return "{$model->telefone}<br><small style='color:gray;'>{$model->enderecoPrincipal}</small>";
                    },
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'attribute' => 'data_registo',
                    'format' => ['datetime', 'php:d/m/Y H:i'],
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                [
                    'attribute' => 'ativo',
                    'format' => 'boolean',
                    'contentOptions' => ['style' => 'text-align: center; font-weight: bold;'],
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{view}',
                    'visibleButtons' => ['view' => fn() => in_array($perfil, ['gerente', 'secretario'])],
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                                'class' => 'btn btn-sm btn-ver',
                                'title' => 'Ver detalhes do cliente',
                            ]);
                        },
                    ],
                    'urlCreator' => fn($action, $model) => Url::to(['cliente/view', 'id' => $model->id_cliente]),
                ],
            ],
        ]); ?>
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

/* Botões */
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

/* Tabela */
.table thead {
    background-color: #f8f9fa;
    font-weight: bold;
}
.table th, .table td {
    vertical-align: middle !important;
    font-size: 0.95rem;
}
.table thead th a {
    color: #000 !important;
    text-decoration: none !important;
    font-weight: bold;
}
.table thead th a:hover {
    color: #000 !important;
    text-decoration: none !important;
}

/* Card de Filtros */
#filtros-container.card {
    border: 2px solid #000;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

/* Inputs e selects */
#filtros-container input,
#filtros-container select {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 6px 10px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
#filtros-container input:hover,
#filtros-container select:hover {
    border-color: #dc3545;
}
#filtros-container input:focus,
#filtros-container select:focus {
    border-color: #dc3545;
    outline: none;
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

<!-- Script: toggle filtros -->
<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;
$this->registerJs($script);
?>
