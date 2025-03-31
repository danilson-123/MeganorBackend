<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Itemcarrinho $model */

$this->title = 'Update Itemcarrinho: ' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itemcarrinhos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id_item' => $model->id_item]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="itemcarrinho-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
