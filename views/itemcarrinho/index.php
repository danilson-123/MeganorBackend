<?php

use app\models\Itemcarrinho;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\ItemcarrinhoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Itemcarrinhos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemcarrinho-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Itemcarrinho', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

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
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Itemcarrinho $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_item' => $model->id_item]);
                 }
            ],
        ],
    ]); ?>


</div>
