<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$this->title = 'Notificações';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="notificacao-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil !== 'cliente'): ?>
        <p><?= Html::a('Criar Notificação', Url::to(['notificacao/criar']), ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <div class="card card-body mb-3">
    <?php $form = ActiveForm::begin([
        'method' => 'get',
        'action' => ['index'],
    ]); ?>

    <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
        '' => 'Todos',
        'lidas' => 'Somente Lidas',
        'nao_lidas' => 'Somente Não Lidas',
        'hoje' => 'Data de Hoje',
        'ultimos_7' => 'Últimos 7 dias',
        'ultimos_30' => 'Últimos 30 dias',
        'promocao' => 'Tipo: Promoção',
        'encomenda' => 'Tipo: Encomenda',
        'sistema' => 'Tipo: Sistema',
        'mensagem' => 'Tipo: Mensagem',
    ], ['prompt' => 'Escolha'])->label('Filtro Geral') ?>

    <div class="form-group mt-2">
        <?= Html::submitButton('Aplicar Filtro', ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::begin(['id' => 'pjax-grid-notificacao', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'titulo',
            //'mensagem:ntext',
            'tipo',
            'data_envio',
            [
                'attribute' => 'mensagem',
                'format' => 'ntext',
                'value' => function ($model) {
                    // Se a notificação é do tipo mensagem e tem referência válida
                    if ($model->tipo === 'mensagem' && $model->id_referencia) {
                        $mensagem = \app\models\Mensagem::findOne($model->id_referencia);
                        return $mensagem ? $mensagem->resposta : '(mensagem não encontrada)';
                    }
            
                    return $model->mensagem; // fallback para os outros tipos
                }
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
                'urlCreator' => function ($action, $model) {
    $rotas = [
        'view' => 'notificacao/' . $model->id_notificacao,
        'update' => 'notificacao/atualizar',
        'delete' => 'notificacao/remover',
    ];
    return Url::to([$rotas[$action] ?? $action, 'id' => $model->id_notificacao]);
},

            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>
