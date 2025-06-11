<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Responder Mensagem';
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 650px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">Responder Mensagem</h2>

        <div class="mb-3">
            <p><strong>Assunto:</strong> <?= Html::encode($model->assunto) ?></p>
            <p><strong>Conteúdo original:</strong> <?= Html::encode($model->conteudo) ?></p>
        </div>

        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field($model, 'resposta')->textarea([
            'rows' => 6,
            'placeholder' => 'Digite aqui sua resposta...',
        ]) ?>

        <div class="form-group text-center mt-4 d-flex justify-content-center gap-3">
            <?= Html::submitButton('Responder', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Voltar', ['index'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
