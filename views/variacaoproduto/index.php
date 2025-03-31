<?php

use app\models\Variacaoproduto;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\VariacaoprodutoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Variacaoprodutos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="variacaoproduto-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Variacaoproduto', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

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
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Variacaoproduto $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_variacao' => $model->id_variacao]);
                 }
            ],
        ],
    ]); ?>


</div>
