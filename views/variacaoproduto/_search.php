<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\VariacaoprodutoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="variacaoproduto-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_variacao') ?>

    <?= $form->field($model, 'id_produto') ?>

    <?= $form->field($model, 'cor') ?>

    <?= $form->field($model, 'tamanho') ?>

    <?= $form->field($model, 'motor') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
