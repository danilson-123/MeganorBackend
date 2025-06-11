<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger text-center mt-5'>Apenas o gerente pode criar ou editar logs.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-logalteracoes-form', 'enablePushState' => false]); ?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4 text-danger text-uppercase fw-bold">
            <?= $model->isNewRecord ? 'Criar Log de Alteração' : 'Atualizar Log de Alteração' ?>
        </h2>

        <?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'entidade')->textInput([
            'placeholder' => 'Nome da Entidade',
        ]) ?>

        <?= $form->field($model, 'descricao')->textarea([
            'placeholder' => 'Descrição da Alteração',
            'rows' => 4,
        ]) ?>

        <?= $form->field($model, 'data')->textInput([
            'readonly' => true,
        ]) ?>

        <?= $form->field($model, 'id_funcionario')->textInput([
            'readonly' => true,
        ]) ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton('Salvar', ['class' => 'btn btn-sm btn-salvar px-4']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php Pjax::end(); ?>

<style>
.btn-salvar {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: 1px solid black;
    padding: 6px 14px;
    border-radius: 6px;
    transition: background-color 0.3s ease;
    font-size: 14px;
}
.btn-salvar:hover {
    background-color: #c82333;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
input.form-control,
textarea.form-control,
select.form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #ced4da;
    font-size: 16px;
}
input.form-control:focus,
textarea.form-control:focus,
select.form-control:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
</style>
