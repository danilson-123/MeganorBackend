<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar banners.</div>";
    return;
}
?>

<div class="d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card p-4 shadow" style="width: 100%; max-width: 600px; border-radius: 12px; border: 2px solid black;">
        <h2 class="text-center mb-4 text-danger">
            <?= $model->isNewRecord ? 'Criar Banner' : 'Atualizar Banner' ?>
        </h2>

        <?php $form = ActiveForm::begin([
            'options' => ['enctype' => 'multipart/form-data'],
        ]); ?>

        <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'descricao')->textarea(['rows' => 3]) ?>
        <?= $form->field($model, 'link_destino')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'ordem')->input('number') ?>
        <?= $form->field($model, 'ativo')->dropDownList([1 => 'Sim', 0 => 'Não'], ['prompt' => 'Selecione']) ?>

        <?php if (!$model->isNewRecord && $model->imagem): ?>
            <div class="mb-3 text-center">
                <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 200px;" loading="lazy">
            </div>
        <?php endif; ?>

        <?= $form->field($model, 'uploadFicheiro')->fileInput() ?>

        <div class="form-group text-center mt-4">
            <?= Html::submitButton('Salvar', ['class' => 'btn btn-danger']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
