<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas funcionários podem editar produtos.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-produto-form', 'enablePushState' => false]); ?>
<div class="produto-form">

<?php $form = ActiveForm::begin([
    'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'],
]); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>
    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'marca')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'descricao')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'preco')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'stock')->textInput() ?>
    <?= $form->field($model, 'id_categoria')->textInput() ?>
    <?php if (!$model->isNewRecord && $model->imagem): ?>
    <div>
        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 200px;">
    </div>
<?php endif; ?>
    <?= $form->field($model, 'uploadFicheiro')->fileInput() ?>
    <?= $form->field($model, 'created_at')->textInput() ?>
    <?= $form->field($model, 'updated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>