<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Endereco $model */

$this->title = 'Atualizar Endereço: ' . $model->id_endereco;
$this->params['breadcrumbs'][] = ['label' => 'Endereços', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_endereco, 'url' => ['view', 'id' => $model->id_endereco]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<div class="endereco-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>


