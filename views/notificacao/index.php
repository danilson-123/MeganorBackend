<?php

use app\models\Notificacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\NotificacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Notificacaos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="notificacao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Notificacao', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_notificacao',
            'titulo',
            'mensagem:ntext',
            'tipo',
            'data_envio',
            //'lida',
            //'id_cliente',
            //'id_funcionario',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Notificacao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_notificacao' => $model->id_notificacao]);
                 }
            ],
        ],
    ]); ?>


</div>
