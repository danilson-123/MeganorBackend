<?php

use app\models\Avaliacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;

if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Avaliação', ['avaliacao/create'], ['class' => 'btn-criar']);
}
?>

<div class="avaliacao-index container">

    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <!-- Filtros personalizados -->
    <div class="card card-body mb-4 border border-dark shadow-sm" id="filtros-container">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
            <div class="col-md-3">
                <?= $form->field($searchModel, 'nota')->dropDownList([
                    '' => 'Todas',
                    1 => 1,
                    2 => 2,
                    3 => 3,
                    4 => 4,
                    5 => 5,
                ], ['prompt' => 'Selecione'])->label('Nota') ?>
            </div>

            <div class="col-md-5">
                <?= $form->field($searchModel, 'produto_nome')->textInput(['placeholder' => 'Nome do produto'])->label('Produto') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-avaliacao-grid']); ?>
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
                    'attribute' => 'nota',
                    'headerOptions' => ['style' => 'font-weight: bold; text-align: center'],
                    'contentOptions' => ['style' => 'text-align: center'],
                ],
                [
                    'label' => 'Cliente',
                    'value' => fn($model) => $model->cliente->nome ?? '(anônimo)',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'label' => 'Produto',
                    'value' => fn($model) => $model->variacao->produto->nome ?? '(desconhecido)',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'data_avaliacao',
                    'value' => fn($model) => $model->data_avaliacao
                        ? Yii::$app->formatter->asDatetime($model->data_avaliacao, 'php:Y-m-d H:i:s')
                        : Html::tag('span', '(não definido)', ['class' => 'text-muted']),
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'attribute' => 'comentario',
                    'headerOptions' => ['style' => 'font-weight: bold;'],
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            $user = Yii::$app->user->identity;
                            $canView = $user->perfil === 'gerente' ||
                                $user->perfil === 'secretario' ||
                                (in_array($user->perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente === $user->id);
                            if (!$canView) return '';
                            return Html::a('<i class="fas fa-eye"></i> Ver', $url, [
                                'class' => 'btn btn-sm btn-ver',
                                'title' => 'Ver Avaliação',
                            ]);
                        },
                    ],
                    'urlCreator' => fn($action, Avaliacao $model) =>
                        Url::to(["avaliacao/view", 'id' => $model->id_avaliacao]),
                ],
            ],
        ]); ?>
    </div>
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

/* Botão de criação */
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

/* Campos com hover e foco vermelho */
input.form-control:hover,
select.form-control:hover,
textarea.form-control:hover {
    border-color: #dc3545 !important;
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
