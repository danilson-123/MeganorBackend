<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Carrinho $model */
/** @var yii\widgets\ActiveForm $form */

?>

<?php Pjax::begin(['id' => 'pjax-carrinho-form']); ?>
<div class="carrinho-form">
<?php $form = ActiveForm::begin([
        'options' => ['data-pjax' => true]
    ]); ?>
 
 <?php if ($model->hasErrors()): ?>
    <div class="alert alert-danger">
        <?= \yii\widgets\ActiveForm::errorSummary($model) ?>
    </div>
<?php endif; ?>
    <!-- CLIENTE não deve poder alterar manualmente o ID -->
    <!-- created_at e updated_at são setados automaticamente no controller -->

    <div class="form-group">
        <?= Html::submitButton('Salvar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<?php Pjax::end(); ?>
