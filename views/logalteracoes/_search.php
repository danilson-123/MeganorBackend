<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\search\LogalteracoesSearch $model */
/** @var yii\widgets\ActiveForm $form */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Apenas secretário e gerente podem aceder à pesquisa
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas funcionários podem pesquisar logs.</div>";
    return;
}
?>

<div class="logalteracoes-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_log') ?>
    <?= $form->field($model, 'entidade') ?>
    <?= $form->field($model, 'descricao') ?>
    <?= $form->field($model, 'data') ?>
    <?= $form->field($model, 'id_funcionario') ?>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
