<?php

use app\models\Mensagem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\MensagemSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Mensagems';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mensagem-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Mensagem', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_mensagem',
            'id_cliente',
            'assunto',
            'conteudo:ntext',
            'data_envio',
            //'respondido',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Mensagem $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_mensagem' => $model->id_mensagem]);
                 }
            ],
        ],
    ]); ?>


</div>
