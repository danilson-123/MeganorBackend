<?php

use app\models\Metodoenvio;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\MetodoenvioSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Metodoenvios';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodoenvio-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Metodoenvio', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_envio',
            'nome',
            'prazo_estimado',
            'ativo',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Metodoenvio $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_envio' => $model->id_envio]);
                 }
            ],
        ],
    ]); ?>


</div>
