<?php

use app\models\Avaliacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="avaliacao-index container">

    <h1 class="mb-4 text-center text-uppercase" style="color: #000; font-weight: bold;">
        <?= Html::encode($this->title) ?>
    </h1>

    <?php if ($perfil === 'cliente') {
        $this->blocks['headerButtons'] = Html::a('Criar Avaliação', ['avaliacao/create'], ['class' => 'btn-criar']);
    } ?>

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
            'tableOptions' => ['class' => 'table table-striped table-bordered mb-0'],
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'nota',
                    'headerOptions' => ['style' => 'font-weight: bold; color: black; text-align: center'],
                    'contentOptions' => ['style' => 'text-align: center'],
                ],
                [
                    'label' => 'Cliente',
                    'value' => fn($model) => $model->cliente->nome ?? '(anônimo)',
                    'headerOptions' => ['style' => 'font-weight: bold; color: black'],
                ],
                [
                    'label' => 'Produto',
                    'value' => fn($model) => $model->variacao->produto->nome ?? '(desconhecido)',
                    'headerOptions' => ['style' => 'font-weight: bold; color: black'],
                ],
                [
                    'attribute' => 'data_avaliacao',
                    'value' => fn($model) => $model->data_avaliacao
                        ? Yii::$app->formatter->asDatetime($model->data_avaliacao, 'php:Y-m-d H:i:s')
                        : Html::tag('span', '(não definido)', ['class' => 'text-muted']),
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'font-weight: bold; color: black'],
                ],
                [
                    'attribute' => 'comentario',
                    'headerOptions' => ['style' => 'font-weight: bold; color: black'],
                ],
                [
                    'class' => ActionColumn::class,
                    'template' => '{view} {update} {delete}',
                    'visibleButtons' => [
                        'view' => function ($model) {
                            $user = Yii::$app->user->identity;
                            return $user->perfil === 'gerente' ||
                                $user->perfil === 'secretario' ||
                                ($user->perfil === 'cliente' && $model->id_cliente === $user->id);
                        },
                        'update' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']),
                        'delete' => fn($model) => in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']),
                    ],
                    'urlCreator' => fn($action, Avaliacao $model) =>
                        Url::to(["avaliacao/{$action}", 'id' => $model->id_avaliacao]),
                ],
            ],
        ]); ?>
    </div>
    <?php Pjax::end(); ?>
</div>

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
.table thead {
    background-color: #f8f9fa;
    font-weight: bold;
}
.table th, .table td {
    vertical-align: middle !important;
}
input.form-control:hover,
select.form-control:hover,
textarea.form-control:hover {
    border-color: #dc3545 !important;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

</style>
