<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Permissao $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="permissao-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_funcionario')->textInput() ?>

    <?= $form->field($model, 'descricao')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
