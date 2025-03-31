<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Endereco $model */

$this->title = 'Update Endereco: ' . $model->id_endereco;
$this->params['breadcrumbs'][] = ['label' => 'Enderecos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_endereco, 'url' => ['view', 'id_endereco' => $model->id_endereco]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="endereco-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
