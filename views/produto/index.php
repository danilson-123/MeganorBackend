<?php

use app\models\Produto;
use yii\helpers\Html;
use yii\grid\ActionColumn;
use yii\grid\GridView;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Produtos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="produto-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p><?= Html::a('Criar Produto', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'nome',
            'descricao:ntext',
            'preco',
            'stock',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                    'delete' => fn($model) => in_array($perfil, ['secretario', 'gerente']),
                ],
                'urlCreator' => fn($action, $model, $key, $index) =>
                    \yii\helpers\Url::to([$action, 'id' => $model->id_produto]),
            ],
        ],
    ]); ?>
</div>
