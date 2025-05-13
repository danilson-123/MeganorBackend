<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-pedido-form', 'enablePushState' => false]); ?>
<div class="pedido-form">

    <?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>
    
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>

    <?php if ($perfil === 'cliente'): ?>
        <?= $form->field($model, 'id_endereco')->textInput() ?>
        <?= $form->field($model, 'id_metodo')->textInput() ?>
        <?= $form->field($model, 'id_envio')->textInput() ?>
       <?php if ($perfil === 'cliente'): ?>
    <?= $form->field($model, 'total')->textInput(['readonly' => true])->label('Total (€)') ?>
<?php else: ?>
    <?= $form->field($model, 'total')->textInput(['readonly' => true]) ?>
<?php endif; ?>


    <?php else: ?>
        <?= $form->field($model, 'id_cliente')->textInput(['readonly' => true]) ?>
        <?= $form->field($model, 'data_pedido')->textInput(['readonly' => true]) ?>

        <?php
            // opções de status válidas para o status atual
            $statusOptions = \app\models\Pedido::getStatusList($model->status);
            $desabilitarStatus = count($statusOptions) <= 1 || $model->status === 'Entregue';
        ?>
        <?= $form->field($model, 'status')->dropDownList(
            $statusOptions,
            [
                'prompt' => 'Selecione o próximo status',
                'disabled' => $desabilitarStatus,
            ]
        ) ?>

        <?= $form->field($model, 'total')->textInput(['readonly' => true]) ?>
        <?= $form->field($model, 'id_endereco')->textInput(['readonly' => true]) ?>
        <?= $form->field($model, 'id_metodo')->textInput(['readonly' => true]) ?>
        <?= $form->field($model, 'id_envio')->textInput() ?>
        <?= $form->field($model, 'pagamento_confirmado')->textInput(['readonly' => true]) ?>
        <?= $form->field($model, 'data_confirmacao_pagamento')->textInput(['readonly' => true]) ?>

    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>