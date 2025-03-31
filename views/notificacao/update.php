<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Notificacao $model */

$this->title = 'Update Notificacao: ' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificacaos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_notificacao, 'url' => ['view', 'id_notificacao' => $model->id_notificacao]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="notificacao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
