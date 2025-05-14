<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Categoria;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar produtos.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-produto-form', 'enablePushState' => false]); ?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">

        <h2 class="text-center mb-4" style="color: #dc3545;">
    <?= $model->isNewRecord ? 'Criar Produto' : 'Atualizar Produto' ?>
</h2>


        <?php $form = ActiveForm::begin([
            'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'],
        ]); ?>

        <?php if ($model->hasErrors()): ?>
            <div class="alert alert-danger">
                <?= $form->errorSummary($model) ?>
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'nome')->textInput(['maxlength' => true, 'placeholder' => 'Nome'])->label(false) ?>
        <?= $form->field($model, 'marca')->textInput(['maxlength' => true, 'placeholder' => 'Marca'])->label(false) ?>
        <?= $form->field($model, 'descricao')->textarea(['rows' => 4, 'placeholder' => 'Descrição'])->label(false) ?>
        <?= $form->field($model, 'preco')->textInput(['type' => 'number', 'step' => '0.01', 'placeholder' => 'Preço'])->label(false) ?>
        <?= $form->field($model, 'stock')->textInput(['type' => 'number', 'placeholder' => 'Stock'])->label(false) ?>

        <?= $form->field($model, 'id_categoria')->dropDownList(
            ArrayHelper::map(Categoria::find()->all(), 'id_categoria', 'nome'),
            ['prompt' => 'Selecione uma categoria']
        )->label(false) ?>

        <?php if (!$model->isNewRecord && $model->imagem): ?>
            <div class="mb-3 text-center">
              <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 200px; border: 1px solid #ccc; padding: 5px;" loading="lazy">
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'uploadFicheiro')->fileInput()->label(false) ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton('Salvar', ['class' => 'btn btn-block btn-salvar w-100']) ?>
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
    border: 2px solid black;
    padding: 10px;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}

.btn-salvar:hover {
    background-color: #c82333;
    color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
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
