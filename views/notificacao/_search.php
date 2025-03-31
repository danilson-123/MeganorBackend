<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\NotificacaoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="notificacao-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_notificacao') ?>

    <?= $form->field($model, 'titulo') ?>

    <?= $form->field($model, 'mensagem') ?>

    <?= $form->field($model, 'tipo') ?>

    <?= $form->field($model, 'data_envio') ?>

    <?php // echo $form->field($model, 'lida') ?>

    <?php // echo $form->field($model, 'id_cliente') ?>

    <?php // echo $form->field($model, 'id_funcionario') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
