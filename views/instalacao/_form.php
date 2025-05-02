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
        'options' => ['data-pjax' => true]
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
    ], ['prompt' => 'Selecione o status']) ?>

<div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>