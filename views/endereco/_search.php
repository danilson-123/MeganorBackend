<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\EnderecoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="endereco-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_endereco') ?>

    <?= $form->field($model, 'id_cliente') ?>

    <?= $form->field($model, 'rua') ?>

    <?= $form->field($model, 'cidade') ?>

    <?= $form->field($model, 'codigo_postal') ?>

    <?php // echo $form->field($model, 'pais') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
