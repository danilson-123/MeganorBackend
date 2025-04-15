<?php

use app\models\Itemcarrinho;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$this->title = 'Itens do Carrinho';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="itemcarrinho-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p><?= Html::a('Adicionar Item', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_item',
            'id_carrinho',
            'id_variacao',
            'quantidade',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => fn($model) => Yii::$app->user->identity->perfil === 'cliente',
                    'update' => fn($model) => Yii::$app->user->identity->perfil === 'cliente',
                    'delete' => fn($model) => Yii::$app->user->identity->perfil === 'cliente',
                ],
                'urlCreator' => fn($action, $model, $key, $index) => Url::to([$action, 'id' => $model->id_item]),
            ],
        ],
    ]); ?>
</div>
