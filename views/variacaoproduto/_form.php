<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerentes podem editar variações de produto.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-variacao-form', 'enablePushState' => false]); ?>
<div class="variacaoproduto-form">

    <?php $form = ActiveForm::begin(['options' => ['data-pjax' => true]]); ?>
    <?= $form->field($model, 'id_produto')->textInput() ?>
    <?= $form->field($model, 'cor')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'tamanho')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'motor')->textInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php Pjax::end(); ?>