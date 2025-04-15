<?php

use app\models\Logalteracoes;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\grid\ActionColumn;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Logs de Alterações';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="logalteracoes-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p><?= Html::a('Criar Log', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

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
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn() => $perfil === 'gerente',
                    'delete' => fn() => $perfil === 'gerente',
                ],
                'urlCreator' => fn($action, $model) => Url::to([$action, 'id' => $model->id_log]),
            ],
        ],
    ]) ?>
</div>
