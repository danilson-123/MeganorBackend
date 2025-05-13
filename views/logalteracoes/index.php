<?php

use app\models\Logalteracoes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Logs de Alterações';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="logalteracoes-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p><?= Html::a('Criar Log', Url::to(['logalteracoes/criar']), ['class' => 'btn btn-success']) ?>        </p>
    <?php endif; ?>

    <div class="filtros-adicionais">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <?= $form->field($searchModel, 'filtroGeral')->dropDownList([
            '' => 'Todos',
            'entidade_produto' => 'Alterações de Produtos',
            'entidade_cliente' => 'Alterações de Clientes',
            'descricao_stock' => 'Alterações de Stock',
            'descricao_estado' => 'Alterações de Estado',
            'hoje' => 'Alterações de Hoje',
        ], ['prompt' => 'Selecione um filtro']) ?>

        <div class="form-group">
            <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
    <?php Pjax::begin(['id' => 'pjax-logalteracoes-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_log',
            'entidade',
            'descricao:ntext',
            'data',
            'id_funcionario',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => $perfil === 'gerente',
                    'delete' => fn() => $perfil === 'gerente',
                ],
               'urlCreator' => function ($action, $model) {
                $rotas = [
               'view' => 'logalteracoes/view',
               'update' => 'logalteracoes/atualizar',
              'delete' => 'logalteracoes/remover',
              ];
               return Url::to([$rotas[$action], 'id' => $model->id_log]);
              },

            ],
        ],
    ]) ?>
    <?php Pjax::end(); ?>
</div>
