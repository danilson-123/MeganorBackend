<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Apenas gerentes podem manipular este formulário.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-funcionario-form', 'enablePushState' => false]); ?>
<div class="funcionario-form">
<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true]
    ]); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'senha')->passwordInput()->label('Palavra-passe (única)') ?>
    <?= $form->field($model, 'perfil')->dropDownList(['secretario' => 'Secretário', 'gerente' => 'Gerente']) ?>
    <?= $form->field($model, 'ativo')->dropDownList([1 => 'Ativo', 0 => 'Inativo']) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>