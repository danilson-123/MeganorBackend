<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\VariacaoprodutoSearch $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="variacaoproduto-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?php
    // Clientes não devem filtrar por campos internos
    if ($perfil !== 'cliente') {
        echo $form->field($model, 'id_variacao');
        echo $form->field($model, 'id_produto');
    }
    ?>

    <?= $form->field($model, 'cor') ?>
    <?= $form->field($model, 'tamanho') ?>
    <?= $form->field($model, 'motor') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
