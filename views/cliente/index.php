<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use app\models\Cliente;
use yii\grid\ActionColumn;

$this->title = 'Clientes';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="cliente-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
            <?= Html::a('Criar Cliente', ['create'], ['class' => 'btn btn-success']) ?>
        </p>
    <?php endif; ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id_cliente',
            'nome',
            'email:email',
            'telefone',
            'data_registo',
            'ativo:boolean',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
                'visibleButtons' => [
                    'update' => $perfil === 'gerente',
                    'delete' => $perfil === 'gerente',
                ],
                'urlCreator' => function ($action, Cliente $model, $key, $index, $column) {
                    return Url::to([$action, 'id' => $model->id_cliente]);
                },
            ],
        ],
    ]); ?>
</div>
