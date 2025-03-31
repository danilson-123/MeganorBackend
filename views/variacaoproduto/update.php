<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Variacaoproduto $model */

$this->title = 'Update Variacaoproduto: ' . $model->id_variacao;
$this->params['breadcrumbs'][] = ['label' => 'Variacaoprodutos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_variacao, 'url' => ['view', 'id_variacao' => $model->id_variacao]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="variacaoproduto-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
