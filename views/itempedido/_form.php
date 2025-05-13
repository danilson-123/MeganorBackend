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

<?php Pjax::begin(['id' => 'pjax-itempedido-form', 'enablePushState' => false]); ?>
<div class="itempedido-form">
<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true]
    ]); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>
    <?= $form->field($model, 'id_pedido')->textInput() ?>
    <?= $form->field($model, 'id_variacao')->textInput() ?>
    <?= $form->field($model, 'quantidade')->input('number', ['min' => 1]) ?>
    <?= $form->field($model, 'preco_unitario')->input('number', ['step' => '0.01', 'min' => 0]) ?>


    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>