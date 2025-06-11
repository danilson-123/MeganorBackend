<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-warning'>Acesso negado à pesquisa avançada.</div>";
    return;
}
?>

<div class="itempedido-search">
    <?php $form = ActiveForm::begin(['action' => ['index'], 'method' => 'get']); ?>

    <?= $form->field($model, 'id_item') ?>
    <?= $form->field($model, 'id_pedido') ?>
    <?= $form->field($model, 'id_variacao') ?>
    <?= $form->field($model, 'quantidade') ?>
    <?= $form->field($model, 'preco_unitario') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
