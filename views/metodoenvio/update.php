<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */

$this->title = 'Update Metodoenvio: ' . $model->id_envio;
$this->params['breadcrumbs'][] = ['label' => 'Metodoenvios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_envio, 'url' => ['view', 'id_envio' => $model->id_envio]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="metodoenvio-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
