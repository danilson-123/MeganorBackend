<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;
$ownAccount = Yii::$app->user->identity->id == $model->id_cliente;
$isCliente = $perfil === 'cliente';
?>

<?php Pjax::begin(['id' => 'pjax-cliente-form', 'enablePushState' => false]); ?>
<div class="cliente-form">

<?php $form = ActiveForm::begin([
    'options' => ['data-pjax' => true]
]); ?>

<?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

<?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'telefone')->textInput(['maxlength' => true]) ?>

<?php if (!$isCliente): ?>
    <?= $form->field($model, 'senha')->passwordInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'data_registo')->input('date') ?>
    <?= $form->field($model, 'ativo')->dropDownList([1 => 'Sim', 0 => 'Não']) ?>
    <?= $form->field($model, 'ultimo_acesso')->input('datetime-local') ?>
<?php endif; ?>

<div class="form-group">
    <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>
