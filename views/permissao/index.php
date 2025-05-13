<?php

use app\models\Permissao;
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Permissões';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="permissao-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p><?= Html::a('Nova Permissão', Url::to(['permissao/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <div class="card card-body mb-3">
    <?php $form = \yii\widgets\ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
    ]); ?>

    <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
        '' => 'Todas as Permissões',
        'atribuidas' => 'Somente Permissões Atribuídas',
        'livres' => 'Somente Permissões Livres',
        'gerir_produtos' => 'Permissões: Gerir Produtos',
        'gerir_encomendas' => 'Permissões: Gerir Encomendas',
        'ultimos_7' => 'Criadas nos Últimos 7 Dias',
        'ultimos_30' => 'Criadas nos Últimos 30 Dias',
    ], ['prompt' => 'Escolha um filtro'])->label('Filtro Geral') ?>

    <div class="form-group mt-2">
        <?= \yii\helpers\Html::submitButton('Aplicar Filtro', ['class' => 'btn btn-primary']) ?>
        <?= \yii\helpers\Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php \yii\widgets\ActiveForm::end(); ?>
</div>
<?php Pjax::begin(['id' => 'pjax-permissao-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_permissao',
            'id_funcionario',
            'descricao',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => $perfil === 'gerente',
                    'delete' => fn() => $perfil === 'gerente',
                ],
               'urlCreator' => fn($action, $model) => Url::to([
    match ($action) {
        'view' => "permissao/{$model->id_permissao}",
        'update' => 'permissao/atualizar',
        'delete' => 'permissao/remover',
        default => $action,
    },
    'id' => $model->id_permissao
]),

            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
