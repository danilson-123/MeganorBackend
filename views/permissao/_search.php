<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\PermissaoSearch $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Apenas gerente e secretário podem pesquisar
if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Você não tem permissão para pesquisar permissões.</div>";
    return;
}
?>

<div class="permissao-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_permissao') ?>
    <?= $form->field($model, 'id_funcionario') ?>
    <?= $form->field($model, 'descricao') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
