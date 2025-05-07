<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\grid\ActionColumn;
use app\models\Metodopagamento;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Métodos de Pagamento';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodopagamento-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['gerente', 'secretario'])): ?>
        <p><?= Html::a('Criar Método de Pagamento', Url::to(['metodopagamento/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>
    <?php Pjax::begin(['id' => 'pjax-metodopagamento-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => null, // sem barra de pesquisa
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'nome',
            [
                'attribute' => 'ativo',
                'value' => fn($model) => $model->ativo ? 'Sim' : 'Não',
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => in_array($perfil, ['gerente', 'secretario']),
                    'delete' => fn() => in_array($perfil, ['gerente', 'secretario']),
                ],
                'urlCreator' => function ($action, $model) {
               $rotas = [
               'view' => 'metodopagamento/view',
              'update' => 'metodopagamento/atualizar',
              'delete' => 'metodopagamento/remover',
              ];
              return Url::to([$rotas[$action], 'id' => $model->id_metodo]);
              },

            ],
        ],
    ]) ?>
    <?php Pjax::end(); ?>
</div>
