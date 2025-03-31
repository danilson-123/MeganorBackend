<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Variacaoproduto $model */

$this->title = 'Create Variacaoproduto';
$this->params['breadcrumbs'][] = ['label' => 'Variacaoprodutos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="variacaoproduto-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
