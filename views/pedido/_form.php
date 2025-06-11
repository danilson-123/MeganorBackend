<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Endereco;
use app\models\Metodopagamento;
use app\models\Metodoenvio;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente','cliente_profissional', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado.</div>";
    return;
}
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4 text-danger">
            <?= $model->isNewRecord ? 'Criar Pedido' : 'Atualizar Pedido: ' . $model->id_pedido ?>
        </h2>

        <?php $form = ActiveForm::begin(); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?php if (in_array($perfil, ['cliente', 'cliente_profissional'])): ?>

            <?= $form->field($model, 'id_endereco')->dropDownList(
                ArrayHelper::map(
                    Endereco::find()->where(['id_cliente' => Yii::$app->user->identity->id])->all(),
                    'id_endereco',
                    fn($e) => "{$e->rua}, {$e->cidade}"
                ),
                ['prompt' => 'Selecione seu endereço']
            ) ?>

            <?= $form->field($model, 'id_metodo')->dropDownList(
                ArrayHelper::map(Metodopagamento::find()->all(), 'id_metodo', 'nome'),
                ['prompt' => 'Selecione o método de pagamento']
            ) ?>

            <?= $form->field($model, 'total')->textInput([
                'readonly' => true,
                'placeholder' => 'Total calculado automaticamente'
            ])->label('Total (€)') ?>

        <?php else: ?>

            <?= $form->field($model, 'id_cliente')->textInput(['readonly' => true]) ?>
            <?= $form->field($model, 'data_pedido')->textInput(['readonly' => true]) ?>

            <?php
                $statusOptions = \app\models\Pedido::getStatusList($model->status);
                $desabilitarStatus = count($statusOptions) <= 1 || $model->status === 'Entregue';
            ?>

            <?= $form->field($model, 'status')->dropDownList(
                $statusOptions,
                [
                    'prompt' => 'Selecione o próximo status',
                    'disabled' => $desabilitarStatus
                ]
            ) ?>

            <?= $form->field($model, 'total')->textInput(['readonly' => true]) ?>

            <?= $form->field($model, 'id_endereco')->dropDownList(
                ArrayHelper::map(
                    Endereco::find()->all(),
                    'id_endereco',
                    fn($e) => "{$e->rua}, {$e->cidade}"
                ),
                ['disabled' => true]
            ) ?>

            <?= $form->field($model, 'id_metodo')->dropDownList(
                ArrayHelper::map(Metodopagamento::find()->all(), 'id_metodo', 'nome'),
                ['disabled' => true]
            ) ?>

            <?= $form->field($model, 'id_envio')->dropDownList(
                ArrayHelper::map(Metodoenvio::find()->all(), 'id_envio', 'nome'),
                ['prompt' => 'Selecione o método de envio']
            ) ?>

            <?= $form->field($model, 'pagamento_confirmado')->dropDownList(
                [1 => 'Sim', 0 => 'Não'],
                ['disabled' => true]
            ) ?>

            <?= $form->field($model, 'data_confirmacao_pagamento')->textInput([
                'readonly' => true,
                'placeholder' => 'Pagamento ainda não confirmado. Verifique antes de confirmar o status de envio.'
            ]) ?>

        <?php endif; ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Criar' : 'Atualizar',
                ['class' => 'btn btn-sm btn-salvar px-4']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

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
