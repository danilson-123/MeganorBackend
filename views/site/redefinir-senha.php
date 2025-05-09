<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Definir nova palavra-passe';
?>

<h1><?= Html::encode($this->title) ?></h1>
<p>Introduza a sua nova palavra-passe e confirme-a.</p>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($modelo, 'novaSenha')->passwordInput()->label('Nova palavra-passe') ?>

<?= $form->field($modelo, 'confirmarSenha')->passwordInput()->label('Confirmar palavra-passe') ?>

<div class="form-group">
    <?= Html::submitButton('Guardar nova palavra-passe', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
