<?php

use yii\helpers\Html; 
use yii\widgets\ActiveForm;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>
<div class="categoria-search">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'nome') ?>
    <?= $form->field($model, 'descricao') ?>

    <div class="form-group">
        <?= $form->field($model, 'temProdutos')->dropDownList([
            '' => 'Todas',
            '1' => 'Com produtos',
            '0' => 'Sem produtos',
        ]) ?>

        <?= $form->field($model, 'produtosIndisponiveis')->checkbox([
            'label' => 'Somente categorias com produtos indisponíveis',
        ]) ?>

        <?= $form->field($model, 'maisProcuradas')->checkbox([
            'label' => 'Exibir categorias mais procuradas primeiro',
        ]) ?>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Pesquisar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Limpar', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
