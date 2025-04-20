<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerente ou secretário podem editar.</div>";
    return;
}
?>

<div class="metodopagamento-form">

    <?php $form = ActiveForm::begin(); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'ativo')->dropDownList([1 => 'Ativo', 0 => 'Inativo'], ['prompt' => 'Selecione']) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
