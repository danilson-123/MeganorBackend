<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\MensagemSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="mensagem-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_mensagem') ?>

    <?= $form->field($model, 'id_cliente') ?>

    <?= $form->field($model, 'assunto') ?>

    <?= $form->field($model, 'conteudo') ?>

    <?= $form->field($model, 'data_envio') ?>

    <?php // echo $form->field($model, 'respondido') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
