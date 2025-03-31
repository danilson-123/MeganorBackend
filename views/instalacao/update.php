<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Instalacao $model */

$this->title = 'Update Instalacao: ' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalacaos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_instalacao, 'url' => ['view', 'id_instalacao' => $model->id_instalacao]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="instalacao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
