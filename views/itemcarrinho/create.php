<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Itemcarrinho $model */

$this->title = 'Create Itemcarrinho';
$this->params['breadcrumbs'][] = ['label' => 'Itemcarrinhos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="itemcarrinho-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
