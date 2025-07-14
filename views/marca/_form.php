<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar marcas.</div>";
    return;
}
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">
            <?= $model->isNewRecord ? 'Criar Marca' : 'Atualizar Marca' ?>
        </h2>

        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data']
        ]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'nome')->textInput(['maxlength' => true, 'placeholder' => 'Nome da marca']) ?>

        <?php if (!$model->isNewRecord && $model->imagem): ?>
            <div class="mb-3 text-center">
                <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 200px; border: 1px solid #ccc; padding: 5px;" loading="lazy">
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'imagem')->fileInput() ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton(
                $model->isNewRecord ? 'Criar Marca' : 'Atualizar Marca',
                ['class' => 'btn btn-danger btn-lg px-5 fw-bold']
            ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
