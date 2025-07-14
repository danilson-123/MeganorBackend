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

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'id_produto')->dropDownList(
            ArrayHelper::map(\app\models\Produto::find()->all(), 'id_produto', 'nome'),
            ['prompt' => 'Selecione um produto']
        ) ?>

        <?= $form->field($model, 'cor')->textInput(['maxlength' => true]) ?>

        <?= $form->field($model, 'manual_instrucao')->fileInput() ?>

        <?= $form->field($model, 'video_tipo')->radioList([
            'vimeo' => 'Usar Link Vimeo',
            'upload' => 'Upload Manual do Vídeo'
        ]) ?>

        <div id="vimeo-link-field">
            <?= $form->field($model, 'video_instalacao')->textInput(['placeholder' => 'https://vimeo.com/...']) ?>
        </div>

        <div id="video-upload-field">
            <?= $form->field($model, 'videoFile')->fileInput() ?>
        </div>

        <div class="text-center">
            <?= Html::submitButton('Salvar', ['class' => 'btn btn-salvar']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>

<?php
$js = <<<JS
$('input[name="Variacaoproduto[video_tipo]"]').on('change', function() {
    if ($(this).val() === 'vimeo') {
        $('#vimeo-link-field').show();
        $('#video-upload-field').hide();
    } else {
        $('#vimeo-link-field').hide();
        $('#video-upload-field').show();
    }
}).trigger('change');
JS;
$this->registerJs($js);
?>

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
