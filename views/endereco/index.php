<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Endereco;

$this->title = 'Endereços';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="endereco-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p><?= Html::a('Criar Endereço', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            'rua',
            'cidade',
            'codigo_postal',
            'pais',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => Yii::$app->user->identity->perfil === 'cliente' && $model->id_cliente === Yii::$app->user->identity->id,
                    'delete' => fn($model) => Yii::$app->user->identity->perfil === 'cliente' && $model->id_cliente === Yii::$app->user->identity->id,
                ],
                'urlCreator' => fn($action, $model) => Url::to([$action, 'id' => $model->id_endereco]),
            ],
        ],
    ]); ?>
</div>
