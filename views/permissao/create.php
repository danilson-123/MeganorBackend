<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Permissao $model */

$this->title = 'Create Permissao';
$this->params['breadcrumbs'][] = ['label' => 'Permissaos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="permissao-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
