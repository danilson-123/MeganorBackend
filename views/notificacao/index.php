<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;

$this->title = 'Notificações';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="notificacao-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil !== 'cliente'): ?>
        <p><?= Html::a('Criar Notificação', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'titulo',
            'mensagem:ntext',
            'tipo',
            'data_envio',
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
                'urlCreator' => fn($action, $model) => Url::to([$action, 'id' => $model->id_notificacao]),
            ],
        ],
    ]); ?>
</div>
