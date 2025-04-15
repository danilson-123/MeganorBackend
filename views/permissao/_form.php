<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;
if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas o gerente pode editar permissões.</div>";
    return;
}
?>

<div class="permissao-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'id_funcionario')->textInput() ?>
    <?= $form->field($model, 'descricao')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
