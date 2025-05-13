<?php

use app\models\Categoria;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\search\CategoriaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categorias';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="categoria-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
    <?= Html::a('Criar Categoria', \yii\helpers\Url::to(['categoria/criar']), [
            'class' => 'btn btn-success',
            'data-pjax' => '0'
        ]) ?>
    </p>
    <?php Pjax::begin(['id' => 'pjax-categoria-grid', 'enablePushState' => false]); ?>
    <?php $form = ActiveForm::begin([
    'method' => 'get',
    'action' => ['index'],
    'options' => ['data-pjax' => true], // <- permite que o filtro funcione com Pjax
]); ?>

<div class="row">
    <div class="col-md-4">
    <?= $form->field($searchModel, 'filtroAvancado')->dropDownList([
    'maisProcuradas' => 'Mais Procuradas',
    'stockBaixo' => 'Stock < 5',
    'comProdutos' => 'Com Produtos',
    'semProdutos' => 'Sem Produtos',
], ['prompt' => 'Todas as Categorias']) ?>

    <div class="col-md-2" style="padding-top: 24px;">
        <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'nome',
                'format' => 'raw',
                'value' => function ($model) {
                    return Html::a(Html::encode($model->nome), ['produtos-por-categoria', 'id' => $model->id_categoria]);
                }
            ],
            'descricao:ntext',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'urlCreator' => function ($action, Categoria $model) {
    $rotas = [
        'view' => 'categoria/view',
        'update' => 'categoria/atualizar',
        'delete' => 'categoria/eliminar',
    ];
    return Url::to([$rotas[$action], 'id' => $model->id_categoria]);
}

            ],
        ],
    ]); ?>

<?php Pjax::end(); ?>

</div>