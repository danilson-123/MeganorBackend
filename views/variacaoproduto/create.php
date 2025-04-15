<?php

use yii\helpers\Html;

$this->title = 'Criar Variação de Produto';
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>

<div class="variacaoproduto-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
