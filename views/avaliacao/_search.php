<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\AvaliacaoSearch $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="avaliacao-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php
    // Clientes não devem filtrar por ID ou cliente
    if ($perfil !== 'cliente') {
        echo $form->field($model, 'id_avaliacao');
        echo $form->field($model, 'id_cliente');
        echo $form->field($model, 'id_variacao');
    }
    ?>

    <?= $form->field($model, 'comentario') ?>
    <?= $form->field($model, 'nota') ?>
    <?php // echo $form->field($model, 'data_avaliacao') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
