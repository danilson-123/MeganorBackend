<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Funcionario;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;


$perfisLista = Funcionario::optsPerfil();

$this->title = 'Funcionários';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="funcionario-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p><?= Html::a('Criar Funcionário', Url::to(['funcionario/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
    ]); ?>

    <div class="row">
        <div class="col-md-3">
            <?= $form->field($searchModel, 'filtroStatus')->dropDownList([
                '' => 'Todos',
                '1' => 'Ativos',
                '0' => 'Inativos',
            ]) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($searchModel, 'filtroPerfil')->dropDownList(
                ['' => 'Todos'] + $perfisLista
            ) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($searchModel, 'nome')->textInput(['placeholder' => 'Nome']) ?>
        </div>

        <div class="col-md-3">
            <?= $form->field($searchModel, 'email')->textInput(['placeholder' => 'Email']) ?>
        </div>
    </div>

    <div class="row" style="padding-top: 10px;">
        <div class="col-md-2">
            <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
        </div>
        <div class="col-md-2">
            <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

    <br>

    <?php Pjax::begin(['id' => 'pjax-funcionario-grid']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_funcionario',
            'nome',
            'email:email',
            'perfil',
            'ativo',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => $perfil === 'gerente',
                    'delete' => fn($model) => $perfil === 'gerente',
                ],
               'urlCreator' => function ($action, Funcionario $model) {
                 $rotas = [
                  'view' => 'funcionario/view',
                  'update' => 'funcionario/atualizar',
                   'delete' => 'funcionario/remover',
                   ];
                  return Url::to([$rotas[$action], 'id' => $model->id_funcionario]);
               },
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
