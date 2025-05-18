<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\Permissao;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Permissões';
$this->params['breadcrumbs'][] = $this->title;

// Botão no topo (navbar)
if ($perfil === 'gerente') {
    $this->blocks['headerButtons'] = Html::a('Nova Permissão', ['permissao/criar'], ['class' => 'btn-criar']);
}
?>

<div class="permissao-index container">

    <!-- Título -->
    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <!-- Botão hambúrguer (mobile) -->
    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>

    <!-- Filtros -->
    <div id="filtros-container" class="card card-body mb-3 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
                    '' => 'Todas as Permissões',
                    'atribuidas' => 'Somente Permissões Atribuídas',
                    'livres' => 'Somente Permissões Livres',
                    'gerir_produtos' => 'Permissões: Gerir Produtos',
                    'gerir_encomendas' => 'Permissões: Gerir Encomendas',
                    'ultimos_7' => 'Criadas nos Últimos 7 Dias',
                    'ultimos_30' => 'Criadas nos Últimos 30 Dias',
                ], ['prompt' => 'Escolha um filtro'])->label('Filtro Geral') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Tabela -->
    <?php Pjax::begin(['id' => 'pjax-permissao-grid']); ?>
    <div class="table-responsive shadow-sm border border-dark rounded">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => null, // ← Removido filtro individual por coluna
            'tableOptions' => ['class' => 'table table-striped table-bordered mb-0'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'id_permissao',
                    'label' => 'ID',
                    'contentOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'label' => 'Funcionário',
                    'value' => function ($model) {
                        return Html::encode($model->funcionario->nome ?? '(não atribuído)');
                    },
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
/* Botão criar */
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

/* Botão "ver" */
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

/* Card filtros */
#filtros-container.card {
    border: 2px solid #000;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

/* Inputs hover/focus */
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
/* Remover azul e sublinhado das colunas ordenáveis */
.table thead th a {
    color: #000 !important;
    text-decoration: none !important;
    font-weight: bold;
}

.table thead th a:hover {
    color: #000 !important;
    text-decoration: none !important;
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
