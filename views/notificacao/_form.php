<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-notificacao-form', 'enablePushState' => false]); ?>
<div class="notificacao-form">
    <?php $form = ActiveForm::begin(); ?>
    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>
    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'mensagem')->textarea(['rows' => 6]) ?>
    <?= $form->field($model, 'tipo')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'data_envio')->textInput(['type' => 'date']) ?>
    <?= $form->field($model, 'lida')->dropDownList([0 => 'Não', 1 => 'Sim']) ?>
    <?= $form->field($model, 'id_cliente')->textInput() ?>
    <?= $form->field($model, 'id_funcionario')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>