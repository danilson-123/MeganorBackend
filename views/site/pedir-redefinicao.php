<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Redefinir Palavra-passe';
?>

<h1><?= Html::encode($this->title) ?></h1>
<p>Por favor, introduza o seu email. Iremos enviar um link para redefinir a sua palavra-passe.</p>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($modelo, 'email')->textInput(['autofocus' => true]) ?>

<div class="form-group">
    <?= Html::submitButton('Enviar link de redefinição', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>