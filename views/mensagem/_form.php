<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado ao formulário.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-mensagem-form', 'enablePushState' => false]); ?>
<div class="mensagem-form">
<?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>
    <?php
    if ($perfil === 'cliente') {
        echo $form->field($model, 'assunto')->textInput(['maxlength' => true]);
        echo $form->field($model, 'conteudo')->textarea(['rows' => 6]);
    }

    if (in_array($perfil, ['secretario', 'gerente'])) {
        echo $form->field($model, 'id_cliente')->textInput();
        echo $form->field($model, 'assunto')->textInput(['maxlength' => true]);
        echo $form->field($model, 'conteudo')->textarea(['rows' => 6]);
        echo $form->field($model, 'data_envio')->textInput(['type' => 'date']);
        echo $form->field($model, 'respondido')->dropDownList([0 => 'Não', 1 => 'Sim']);
    }
    ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>