<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Endereco $model */

$this->title = 'Create Endereco';
$this->params['breadcrumbs'][] = ['label' => 'Enderecos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="endereco-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
