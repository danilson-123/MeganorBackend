<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Carrinho $model */

$this->title = 'Update Carrinho: ' . $model->id_carrinho;
$this->params['breadcrumbs'][] = ['label' => 'Carrinhos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_carrinho, 'url' => ['view', 'id_carrinho' => $model->id_carrinho]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="carrinho-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
