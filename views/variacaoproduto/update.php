<?php

use yii\helpers\Html;

$this->title = 'Atualizar Variação: ' . $model->id_variacao;
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_variacao, 'url' => ['view', 'id' => $model->id_variacao]];
$this->params['breadcrumbs'][] = 'Atualizar';

?>

<div class="variacaoproduto-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
