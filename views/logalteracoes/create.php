<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Logalteracoes $model */

$this->title = 'Create Logalteracoes';
$this->params['breadcrumbs'][] = ['label' => 'Logalteracoes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="logalteracoes-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
