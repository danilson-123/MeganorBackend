<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="mensagem-search">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php
   if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
        echo $form->field($model, 'id_mensagem');
        echo $form->field($model, 'id_cliente');
    }
    ?>

    <?= $form->field($model, 'assunto') ?>
    <?= $form->field($model, 'conteudo') ?>
    <?= $form->field($model, 'data_envio') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
