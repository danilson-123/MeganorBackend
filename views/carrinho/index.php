<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\search\CarrinhoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Carrinhos';
$this->params['breadcrumbs'][] = ['label' => 'Carrinhos', 'url' => Url::to(['carrinho/index'])];
?>
<div class="carrinho-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
    <?= Html::a('Criar Carrinho', Url::to(['carrinho/create']), [
            'class' => 'btn btn-success',
            'data-pjax' => '0'
        ]) ?>
    </p>

    <?php Pjax::begin(['id' => 'pjax-carrinho-grid', 'enablePushState' => false]); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => null, // remove filtros
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_carrinho',
            'created_at',
            'updated_at',
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view}', // SOMENTE visualizar
                'urlCreator' => function ($action, $model) {
                    return Url::to(["carrinho/{$action}", 'id' => $model->id_carrinho]);
                },
            ],
        ],
    ]); ?>
 <?php Pjax::end(); ?>
</div>
