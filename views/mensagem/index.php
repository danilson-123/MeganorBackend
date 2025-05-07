<?php

use app\models\Mensagem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Mensagens';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="mensagem-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
        <?= Html::a('Nova Mensagem', Url::to(['mensagem/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <div class="filtros-adicionais">
    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
    ]); ?>

    <?= $form->field($searchModel, 'filtroGeral')->dropDownList([
        '' => '--- Todos ---',
        'respondidas' => 'Mensagens Respondidas',
        'nao_respondidas' => 'Mensagens Não Respondidas',
        'hoje' => 'Mensagens de Hoje',
        'ultimos_7_dias' => 'Mensagens dos Últimos 7 Dias',
        'este_mes' => 'Mensagens deste Mês',
    ]) ?>

    <?= $form->field($searchModel, 'assunto_search')->textInput(['placeholder' => 'Pesquisar por Assunto']) ?>

    <?= $form->field($searchModel, 'data_inicio')->input('date') ?>
    <?= $form->field($searchModel, 'data_fim')->input('date') ?>

    <div class="form-group">
        <?= Html::submitButton('Filtrar', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::begin(['id' => 'pjax-grid-mensagem', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_mensagem',
            'assunto',
            'data_envio',
            'respondido:boolean',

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
                    'update' => function () {
                        return in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']);
                    },
                    'delete' => function () {
                        return in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']);
                    },
                ],
                'urlCreator' => function ($action, Mensagem $model) {
                $rotas = [
                'view' => 'mensagem/view',
               'update' => 'mensagem/atualizar',
              'delete' => 'mensagem/remover',
               ];
               return Url::to([$rotas[$action], 'id' => $model->id_mensagem]);
             },

            ],
        ],
    ]); ?>
<?php Pjax::end(); ?>
</div>
