<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use app\models\Funcionario;

$this->title = 'Funcionários';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="funcionario-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p><?= Html::a('Criar Funcionário', ['create'], ['class' => 'btn btn-success']) ?></p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_funcionario',
            'nome',
            'email:email',
            'perfil',
            'ativo',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => fn($model) => $perfil === 'gerente',
                    'delete' => fn($model) => $perfil === 'gerente',
                ],
                'urlCreator' => fn($action, Funcionario $model) => Url::to([$action, 'id' => $model->id_funcionario]),
            ],
        ],
    ]); ?>
</div>
