<?php
use app\models\Instalacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;


$this->title = 'Instalações';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="instalacao-index">
    <h1><?= Html::a('Criar Instalação', Url::to(['instalacao/criar']), ['class' => 'btn btn-success']) ?>
    </h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p><?= Html::a('Criar Instalação', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>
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
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'filtroConclusao')->dropDownList([
            '' => 'Todas',
            '1' => 'Concluídas',
            '0' => 'Não Concluídas',
        ]) ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'pedido_id')->textInput(['placeholder' => 'ID do Pedido']) ?>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_agendada_inicio')->input('date') ?>
    </div>

    <div class="col-md-3">
        <?= $form->field($searchModel, 'data_agendada_fim')->input('date') ?>
    </div>

    <div class="col-md-3" style="padding-top: 24px;">
        <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Limpar Filtros', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>


<?php ActiveForm::end(); ?>


<?php Pjax::begin(['id' => 'pjax-instalacao-grid']); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_pedido',
            'data_agendada',
            'status',
            'concluida',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => true,
                    'update' => fn() => in_array($perfil, ['secretario', 'gerente']),
                    'delete' => fn() => $perfil === 'gerente',
                ],
                'urlCreator' => function ($action, Instalacao $model) {
                $rotas = [
                'view' => 'instalacao/view',
                'update' => 'instalacao/atualizar',
                'delete' => 'instalacao/remover',
                ];
                return Url::to([$rotas[$action], 'id' => $model->id_instalacao]);
                },

            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
