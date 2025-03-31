<?php

use app\models\Permissao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\PermissaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Permissaos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permissao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Permissao', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_permissao',
            'id_funcionario',
            'descricao',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Permissao $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_permissao' => $model->id_permissao]);
                 }
            ],
        ],
    ]); ?>


</div>
