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

<?php Pjax::begin(['id' => 'pjax-instalacao-form', 'enablePushState' => false]); ?>
<div class="instalacao-form">

<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true, 'enctype' => 'multipart/form-data'],
    ]); ?>

    <?php if ($model->hasErrors()): ?>
        <div class="alert alert-danger">
            <?= $form->errorSummary($model) ?>
        </div>
    <?php endif; ?>

    <?= $form->field($model, 'id_pedido')->textInput() ?>

    <?= $form->field($model, 'data_agendada')->input('date') ?>

    <?= $form->field($model, 'status')->dropDownList([
        'pendente' => 'Pendente',
        'agendada' => 'Agendada',
        'concluida' => 'Concluída'
    ], [
        'prompt' => 'Selecione o status',
        'id' => 'status-select'
    ]) ?>

    <!-- ⬇️ Campo de upload que só aparece se status == 'concluida' -->
    <div id="imagem-upload-wrapper" style="display: none;">
        <?= $form->field($model, 'uploadFicheiro')->fileInput() ?>
        <?php if (!$model->isNewRecord && $model->imagem): ?>
            <div>
                <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" alt="Comprovativo" style="max-width: 200px; margin-top: 10px;">
            </div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>

<?php
// Script para mostrar/esconder campo de imagem dinamicamente
$this->registerJs(<<<JS
    function toggleUploadField() {
        const status = $('#status-select').val();
        if (status === 'concluida') {
            $('#imagem-upload-wrapper').slideDown();
        } else {
            $('#imagem-upload-wrapper').slideUp();
        }
    }

    toggleUploadField(); // Executa ao carregar

    $('#status-select').on('change', function() {
        toggleUploadField();
    });
JS);
?>
