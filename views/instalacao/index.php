<?php
use app\models\Instalacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Instalações';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="instalacao-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p><?= Html::a('Criar Instalação', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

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
                'urlCreator' => fn($action, Instalacao $model) => Url::to([$action, 'id' => $model->id_instalacao]),
            ],
        ],
    ]); ?>
</div>
