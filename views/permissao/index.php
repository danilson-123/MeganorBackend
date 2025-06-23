<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\Permissao;
use app\models\search\PermissaoSearch;

/** @var yii\web\View $this */
/** @var app\models\search\PermissaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Permissões';
$this->params['breadcrumbs'][] = $this->title;

if ($perfil === 'gerente') {
    $this->blocks['headerButtons'] = Html::a('Nova Permissão', ['permissao/criar'], ['class' => 'btn-criar']);
}
?>

<div class="permissao-index container">

    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>

    <div id="filtros-container" class="card card-body mb-3 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-6">
                <?= $form->field($searchModel, 'descricao')
                    ->dropDownList(PermissaoSearch::permissoesExistentes(), [
                        'prompt' => 'Todas as Permissões',
                    ])->label('Permissão') ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($searchModel, 'id_funcionario')
                    ->dropDownList(PermissaoSearch::funcionariosComPermissao(), [
                        'prompt' => 'Todos os Funcionários',
                    ])->label('Funcionário') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn-criar']) ?>
            <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-permissao-grid']); ?>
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
                    'attribute' => 'id_permissao',
                    'label' => 'ID',
                    'contentOptions' => ['style' => 'font-weight: bold;'],
                     'headerOptions' => ['class' => 'text-white text-center'],
                ],
                [
                    'label' => 'Funcionário',
                    'value' => fn($model) => Html::encode($model->funcionario->nome ?? '(não atribuído)'),
                    'format' => 'raw',
                    'contentOptions' => ['style' => 'white-space: nowrap;'],
                ],
                'descricao',
                [
                    'class' => ActionColumn::class,
                    'template' => '{view}',
                    'buttons' => [
                        'view' => fn($url, $model) => Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                            'class' => 'btn btn-sm btn-ver',
                            'title' => 'Ver Permissão',
                        ]),
                    ],
                    'urlCreator' => fn($action, $model) => Url::to(["permissao/view", 'id' => $model->id_permissao]),
                ],
            ],
        ]); ?>
    </div>
    <?php Pjax::end(); ?>
</div>

<!-- Estilo -->
<style>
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
    font-size: 0.95rem;
}
.table thead th a {
    color: #fff !important;
    text-decoration: none !important;
    font-weight: bold;
}
.table thead th a:hover {
    color: #000 !important;
    text-decoration: none !important;
}
#filtros-container.card {
    border: 2px solid #000;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}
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
/* Aplica fundo escuro ao cabeçalho */
.grid-dark-header thead {
    background-color: #212529 !important;
}

.table-dark th {
    color: white !important;
    font-weight: bold;
    text-align: center;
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

<!-- Script toggle filtros mobile -->
<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;
$this->registerJs($script);
?>
