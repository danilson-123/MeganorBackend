<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Metodoenvio;
use yii\widgets\Pjax;

$this->title = 'Métodos de Envio';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="metodoenvio-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
            <?= Html::a('Criar Método de Envio', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>
    <?php Pjax::begin(['id' => 'pjax-grid-metodoenvio', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'nome',
            'prazo_estimado',
            'ativo',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => Yii::$app->user->identity->perfil === 'gerente',
                    'delete' => fn($model) => Yii::$app->user->identity->perfil === 'gerente',
                ],
                'urlCreator' => fn($action, $model, $key, $index) => Url::to([$action, 'id' => $model->id_envio]),
            ],
        ],
    ]) ?>
    <?php Pjax::end(); ?>
</div>
