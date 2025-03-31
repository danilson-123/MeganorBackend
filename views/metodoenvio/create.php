<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */

$this->title = 'Create Metodoenvio';
$this->params['breadcrumbs'][] = ['label' => 'Metodoenvios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodoenvio-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
