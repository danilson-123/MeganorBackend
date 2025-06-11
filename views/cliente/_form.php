<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->isGuest ? null : Yii::$app->user->identity->perfil;
$ownAccount = !Yii::$app->user->isGuest && Yii::$app->user->identity->id == $model->id_cliente;
$isCliente = in_array($perfil, ['cliente', 'cliente_profissional']);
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
<?php endif; ?>

<?= $form->field($model, 'solicita_perfil_profissional')->checkbox([
    'label' => 'Sou um cliente profissional (solicitar aprovação)',
]) ?>

<div class="form-group">
    <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>
