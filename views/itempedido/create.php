<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Itempedido $model */

$this->title = 'Create Itempedido';
$this->params['breadcrumbs'][] = ['label' => 'Itempedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itempedido-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
