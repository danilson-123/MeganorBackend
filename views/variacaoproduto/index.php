<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Variacaoproduto;

$this->title = 'Variações de Produto';
$this->params['breadcrumbs'][] = $this->title;
$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="variacaoproduto-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
            <?= Html::a('Criar Variação', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_variacao',
            'id_produto',
            'cor',
            'tamanho',
            'motor',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => $perfil === 'gerente',
                    'delete' => fn() => $perfil === 'gerente',
                ],
                'urlCreator' => fn($action, $model) => Url::to([$action, 'id' => $model->id_variacao]),
            ],
        ],
    ]); ?>
</div>
