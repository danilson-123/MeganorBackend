<?php

use app\models\Instalacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\InstalacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Instalacaos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="instalacao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Instalacao', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_instalacao',
            'id_pedido',
            'data_agendada',
            'status',
            'concluida',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Instalacao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_instalacao' => $model->id_instalacao]);
                 }
            ],
        ],
    ]); ?>


</div>
