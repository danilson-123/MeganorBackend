<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional'])){
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem aceder ao formulário.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-itemcarrinho-form', 'enablePushState' => false]); ?>
<div class="itemcarrinho-form">
<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true]
    ]); ?>
    <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>
    <?= $form->field($model, 'id_carrinho')->textInput() ?>
    <?= $form->field($model, 'id_variacao')->textInput() ?>
    <?= $form->field($model, 'quantidade')->input('number', ['min' => 1]) ?>


    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>
