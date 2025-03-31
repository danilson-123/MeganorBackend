<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */

$this->title = $model->id_envio;
$this->params['breadcrumbs'][] = ['label' => 'Metodoenvios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="metodoenvio-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_envio' => $model->id_envio], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_envio' => $model->id_envio], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_envio',
            'nome',
            'prazo_estimado',
            'ativo',
        ],
    ]) ?>

</div>
