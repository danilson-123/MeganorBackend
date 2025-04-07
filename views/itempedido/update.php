<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Itempedido $model */

$this->title = 'Update Itempedido: ' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itempedidos', 'url' => ['index']];
<<<<<<< HEAD
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id' => $model->id_item]];
=======
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id_item' => $model->id_item]];
>>>>>>> b23a16c45430598168c9a108eced17817be3b43b
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="itempedido-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
