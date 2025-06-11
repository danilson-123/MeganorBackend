<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente','cliente_profissional', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado ao formulário.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-mensagem-form', 'enablePushState' => false]); ?>
<div class="mensagem-form">

<?php $form = ActiveForm::begin([
    'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'], // necessário para upload
]); ?>

<?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= $form->errorSummary($model) ?>
    </div>
<?php endif; ?>

<?php
if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo $form->field($model, 'assunto')->dropDownList([
        'Pedido de Apoio ao Cliente' => 'Pedido de Apoio ao Cliente',
        'Pedido de Orçamento' => 'Pedido de Orçamento',
        'Pedido de Instalação' => 'Pedido de Instalação',
    ], ['prompt' => 'Selecione o assunto', 'id' => 'assunto-select']);

    echo $form->field($model, 'conteudo')->textarea(['rows' => 6]);

    echo '<div id="upload-container" style="display:none">';
    echo $form->field($model, 'uploadFicheiro')->fileInput();
    echo '</div>';
}

if (in_array($perfil, ['secretario', 'gerente'])) {
    echo $form->field($model, 'id_cliente')->textInput();
    echo $form->field($model, 'assunto')->textInput(['maxlength' => true]);
    echo $form->field($model, 'conteudo')->textarea(['rows' => 6]);
    echo $form->field($model, 'data_envio')->textInput(['type' => 'date']);
    echo $form->field($model, 'respondido')->dropDownList([0 => 'Não', 1 => 'Sim']);
}
?>

<div class="form-group">
    <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
</div>

<?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>

<?php
// JS condicional para mostrar campo de upload
$js = <<<JS
function toggleUploadField() {
    var assunto = document.getElementById('assunto-select')?.value;
    var container = document.getElementById('upload-container');
    if (assunto === 'Pedido de Apoio ao Cliente') {
        container.style.display = 'block';
    } else {
        container.style.display = 'none';
    }
}
document.getElementById('assunto-select')?.addEventListener('change', toggleUploadField);
toggleUploadField(); // chamada inicial
JS;

$this->registerJs($js);
?>
