<?php

use app\models\Avaliacao;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\search\AvaliacaoSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Avaliações';
$this->params['breadcrumbs'][] = $this->title;

// Captura perfil autenticado
$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="avaliacao-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
            <?= Html::a('Criar Avaliação', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

           // 'id_avaliacao',
           // 'id_cliente',
            //'id_variacao',
            'comentario:ntext',
            'nota',
            'data_avaliacao',

            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'view' => function ($model) {
                        $user = Yii::$app->user->identity;
                        return $user->perfil === 'gerente' ||
                               $user->perfil === 'secretario' ||
                               ($user->perfil === 'cliente' && $model->id_cliente === $user->id);
                    },
                    'update' => function ($model) {
                        $perfil = Yii::$app->user->identity->perfil;
                        return in_array($perfil, ['secretario', 'gerente']);
                    },
                    'delete' => function ($model) {
                        $perfil = Yii::$app->user->identity->perfil;
                        return in_array($perfil, ['secretario', 'gerente']);
                    },
                ],
                'urlCreator' => function ($action, $model, $key, $index) {
                    return Url::to([$action, 'id' => $model->id_avaliacao]);
                },
            ],
        ],
    ]); ?>
</div>
