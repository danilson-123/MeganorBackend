<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\Instalacao;

$perfil = Yii::$app->user->identity->perfil ?? null;
$this->title = 'Instalações';
$this->params['breadcrumbs'][] = $this->title;

// Botão "Criar Instalação" visível apenas para gerente ou secretário
if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Instalação', ['instalacao/criar'], ['class' => 'btn-criar']);
}
?>

<div class="instalacao-index container">

    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>

    <!-- Botão hambúrguer para mobile -->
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
            <div class="col-md-3">
                <?= $form->field($searchModel, 'filtroStatus')->dropDownList([
                    '' => 'Todos os Status',
                    'pendente' => 'Pendente',
                    'agendada' => 'Agendada',
                    'concluida' => 'Concluída',
                    'cancelada' => 'Cancelada',
                ])->label('Filtro Status') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'pedido_id')->textInput(['placeholder' => 'ID do Pedido'])->label('Pedido Id') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'data_agendada_inicio')->input('date')->label('Data Agendada Ini') ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($searchModel, 'data_agendada_fim')->input('date')->label('Data Agendada Fim') ?>
            </div>
        </div>

        <div class="form-group mt-3">
            <?= Html::submitButton('Filtrar', ['class' => 'btn-criar']) ?>
            <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Tabela -->
    <?php Pjax::begin(['id' => 'pjax-instalacao-grid']); ?>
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
                    'label' => 'ID Pedido',
                    'enableSorting' => false,
                    'headerOptions' => ['style' => ' font-weight: bold;'],
                ],
                [
                    'attribute' => 'data_agendada',
                    'enableSorting' => false,
                    'headerOptions' => ['style' => ' font-weight: bold;'],
                ],
                [
                    'attribute' => 'status',
                    'enableSorting' => false,
                    'headerOptions' => ['style' => ' font-weight: bold;'],
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                                'class' => 'btn btn-sm btn-ver',
                                'title' => 'Ver Instalação',
                            ]);
                        },
                    ],
                    'urlCreator' => fn($action, $model) => Url::to(['instalacao/view', 'id' => $model->id_instalacao]),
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

<!-- Estilos -->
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
    font-size: 0.95rem;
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

<!-- Script toggle filtros -->
<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;
$this->registerJs($script);
?>
