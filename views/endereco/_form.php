<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'cliente') {
    echo "<div class='alert alert-danger'>Apenas clientes podem alterar endereços.</div>";
    return;
}
?>

<div class="endereco-form">

    <?php $form = ActiveForm::begin(); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

    <?= $form->field($model, 'rua')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'cidade')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'codigo_postal')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'pais')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
