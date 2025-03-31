<?php

use app\models\Logalteracoes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\LogalteracoesSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Logalteracoes';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="logalteracoes-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Logalteracoes', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_log',
            'entidade',
            'descricao:ntext',
            'data',
            'id_funcionario',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Logalteracoes $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_log' => $model->id_log]);
                 }
            ],
        ],
    ]); ?>


</div>
