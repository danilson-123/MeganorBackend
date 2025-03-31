<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\ItempedidoSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="itempedido-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_item') ?>

    <?= $form->field($model, 'id_pedido') ?>

    <?= $form->field($model, 'id_variacao') ?>

    <?= $form->field($model, 'quantidade') ?>

    <?= $form->field($model, 'preco_unitario') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
