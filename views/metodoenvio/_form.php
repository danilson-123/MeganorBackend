<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerentes podem editar métodos de envio.</div>";
    return;
}
?>
<?php Pjax::begin(['id' => 'pjax-metodoenvio-form', 'enablePushState' => false]); ?>
<div class="metodoenvio-form">
<?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
    <?php endif; ?>
    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'prazo_estimado')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'ativo')->dropDownList([1 => 'Ativo', 0 => 'Inativo']) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php Pjax::end(); ?>