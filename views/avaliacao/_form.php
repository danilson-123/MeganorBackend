<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Avaliacao $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Acesso somente para cliente e secretário
if (!in_array($perfil, ['cliente','cliente_profissional', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Você não tem permissão para acessar este formulário.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-avaliacao-form', 'enablePushState' => false]); ?>
<div class="avaliacao-form">

<?php $form = ActiveForm::begin([
    'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'], // necessário para upload
]); ?>

<?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

<?php
// CLIENTE: só pode comentar e dar nota (os outros campos são preenchidos no controller)
if (in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional'])) {
    echo $form->field($model, 'comentario')->textarea(['rows' => 6]);
    echo $form->field($model, 'nota')->textInput();
    echo $form->field($model, 'uploadFicheiro')->fileInput(); // Upload opcional para cliente
}

// SECRETÁRIO e GERENTE: podem preencher tudo
if (in_array($perfil, ['secretario', 'gerente'])) {
    echo $form->field($model, 'id_cliente')->textInput();
    echo $form->field($model, 'id_variacao')->textInput();
    echo $form->field($model, 'comentario')->textarea(['rows' => 6]);
    echo $form->field($model, 'nota')->textInput();
    echo $form->field($model, 'data_avaliacao')->textInput(['type' => 'date']);
    echo $form->field($model, 'uploadFicheiro')->fileInput(); // Upload opcional para funcionário
}
?>

<div class="form-group">
    <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>
