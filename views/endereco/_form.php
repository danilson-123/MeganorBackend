<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Apenas clientes podem alterar endereços.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-endereco-form', 'enablePushState' => false]); ?>
<div class="endereco-form">

<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true],
    ]); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

    <?= $form->field($model, 'rua')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'cidade')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'codigo_postal')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'pais')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>