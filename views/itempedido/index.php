<?php

use app\models\Itempedido;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\ItempedidoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Itempedidos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itempedido-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Itempedido', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_item',
            'id_pedido',
            'id_variacao',
            'quantidade',
            'preco_unitario',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Itempedido $model, $key, $index, $column) {
<<<<<<< HEAD
                    return Url::toRoute([$action, 'id' => $model->id_item]);
=======
                    return Url::toRoute([$action, 'id_item' => $model->id_item]);
>>>>>>> b23a16c45430598168c9a108eced17817be3b43b
                 }
            ],
        ],
    ]); ?>


</div>
