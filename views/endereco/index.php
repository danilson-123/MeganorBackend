<?php

use app\models\Endereco;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\EnderecoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Enderecos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="endereco-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Endereco', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_endereco',
            'id_cliente',
            'rua',
            'cidade',
            'codigo_postal',
            //'pais',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Endereco $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_endereco' => $model->id_endereco]);
                 }
            ],
        ],
    ]); ?>


</div>
