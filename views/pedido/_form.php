<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="pedido-form">

   
    <?php $form = ActiveForm::begin(); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>
    <?php if ($perfil === 'cliente'): ?>
        <?= $form->field($model, 'id_endereco')->textInput() ?>
        <?= $form->field($model, 'id_metodo')->textInput() ?>
        <?= $form->field($model, 'id_envio')->textInput() ?>
        <?= $form->field($model, 'total')->textInput(['maxlength' => true]) ?>
    <?php else: ?>
        <?= $form->field($model, 'id_cliente')->textInput() ?>
        <?= $form->field($model, 'data_pedido')->textInput() ?>
        <?= $form->field($model, 'status')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'total')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'id_endereco')->textInput() ?>
        <?= $form->field($model, 'id_metodo')->textInput() ?>
        <?= $form->field($model, 'id_envio')->textInput() ?>
        <?= $form->field($model, 'pagamento_confirmado')->textInput() ?>
        <?= $form->field($model, 'data_confirmacao_pagamento')->textInput() ?>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
