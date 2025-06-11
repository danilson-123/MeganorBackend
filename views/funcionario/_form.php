<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;
use app\models\Funcionario;
use app\models\Permissao;

// Usuário logado
$usuario = Funcionario::find()
    ->with('permissaos')
    ->where(['id_funcionario' => Yii::$app->user->identity->id])
    ->one();

$perfil = $usuario->perfil ?? null;
$temPermissaoAtualizar = $usuario && $usuario->temPermissao(Permissao::FUNCIONARIO_ATUALIZAR);
$temPermissaoCriar = $usuario && $usuario->temPermissao(Permissao::FUNCIONARIO_CRIAR);

// Bloco de controle de acesso
if ($model->isNewRecord) {
    // Criação: precisa ser gerente ou ter permissão FUNCIONARIO_CRIAR
    if ($perfil !== 'gerente' && !$temPermissaoCriar) {
        echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas gerentes ou funcionários com permissão podem criar funcionários.</div>";
        return;
    }
} else {
    // Atualização: mantém como já estava
    if ($perfil !== 'gerente' && !$temPermissaoAtualizar) {
        echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas gerentes ou funcionários com permissão de atualização podem editar funcionários.</div>";
        return;
    }
}
?>

<?php Pjax::begin(['id' => 'pjax-funcionario-form', 'enablePushState' => false]); ?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">
            <?= $model->isNewRecord ? 'Criar Funcionário' : 'Atualizar Funcionário' ?>
        </h2>

        <?php $form = ActiveForm::begin([
            'options' => ['data-pjax' => true]
        ]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'nome')->textInput(['maxlength' => true, 'placeholder' => 'Nome do funcionário']) ?>
        <?= $form->field($model, 'email')->textInput(['maxlength' => true, 'placeholder' => 'Email do funcionário']) ?>
        <?= $form->field($model, 'senha')->passwordInput(['placeholder' => 'Palavra-passe (única)'])->label('Palavra-passe (única)') ?>
        <?= $form->field($model, 'perfil')->dropDownList(['secretario' => 'Secretário', 'gerente' => 'Gerente'], ['prompt' => 'Selecione o perfil']) ?>
        <?= $form->field($model, 'ativo')->dropDownList([1 => 'Ativo', 0 => 'Inativo'], ['prompt' => 'Selecione o estado']) ?>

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
