<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Marca $model */

$this->title = 'Atualizar Marca: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Marcas', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<div class="marca-update container">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
