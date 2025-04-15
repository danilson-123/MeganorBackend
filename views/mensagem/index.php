<?php

use app\models\Mensagem;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Mensagens';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="mensagem-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'cliente'): ?>
        <p>
            <?= Html::a('Nova Mensagem', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_mensagem',
            'assunto',
            'data_envio',
            'respondido:boolean',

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
                    'update' => function () {
                        return in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']);
                    },
                    'delete' => function () {
                        return in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']);
                    },
                ],
                'urlCreator' => function ($action, Mensagem $model) {
                    return Url::to([$action, 'id' => $model->id_mensagem]);
                },
            ],
        ],
    ]); ?>

</div>
