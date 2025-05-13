<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Apenas gerentes podem editar ou criar logs.</div>";
    return;
}
?>
<?php Pjax::begin(['id' => 'pjax-logalteracoes-form', 'enablePushState' => false]); ?>
<div class="logalteracoes-form">
    <?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>
    <?= $form->field($model, 'entidade')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'descricao')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'data')->textInput(['readonly' => true]) ?>
    <?= $form->field($model, 'id_funcionario')->textInput(['readonly' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>