<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">
            <?= $model->isNewRecord ? 'Criar Variação' : 'Atualizar Variação' ?>
        </h2>

        <?php $form = ActiveForm::begin([
            'options' => [
                'data-pjax' => true,
                'enctype' => 'multipart/form-data',
            ],
        ]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?php if ($model->isNewRecord): ?>
            <?= $form->field($model, 'id_produto')->dropDownList(
                ArrayHelper::map(\app\models\Produto::find()->all(), 'id_produto', 'nome'),
                ['prompt' => 'Selecione um produto']
            ) ?>
        <?php else: ?>
            <div class="form-group">
                <label><strong>Produto</strong></label>
                <input type="text" class="form-control" value="<?= Html::encode($model->produto->nome ?? 'Indefinido') ?>" readonly>
                <?= Html::activeHiddenInput($model, 'id_produto') ?>
            </div>
        <?php endif; ?>

        <?php if ($model->isNewRecord): ?>
            <?= $form->field($model, 'cor')->textInput(['maxlength' => true, 'placeholder' => 'Cor']) ?>
        <?php elseif (isset($outrasVariacoes)): ?>
            <div class="form-group mt-3">
                <label><strong>Cores do Produto:</strong></label>
                <ul style="list-style: none; padding-left: 0;">
                    <?php foreach ($outrasVariacoes as $variacao): ?>
                        <li>
                            <?= Html::checkbox(
                                "coresAtivas[{$variacao->id_variacao}]",
                                (bool) $variacao->ativo,
                                ['label' => Html::encode($variacao->cor)]
                            ) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'manual_instrucao')->fileInput() ?>

        <?= $form->field($model, 'video_instalacao')->textInput(['maxlength' => true, 'placeholder' => 'https://vimeo.com/123456']) ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton('Salvar', ['class' => 'btn btn-sm btn-salvar px-4']) ?>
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
    color: white;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}

input.form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #ced4da;
    font-size: 16px;
}

input.form-control:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
</style>
