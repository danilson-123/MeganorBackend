<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;
if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas o gerente pode editar permissões.</div>";
    return;
}
?>
<?php Pjax::begin(['id' => 'pjax-permissao-form', 'enablePushState' => false]); ?>
<div class="permissao-form">

    <?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>
    <?= $form->field($model, 'id_funcionario')->textInput() ?>
    <?= $form->field($model, 'descricao')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>