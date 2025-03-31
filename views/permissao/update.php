<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Permissao $model */

$this->title = 'Update Permissao: ' . $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissaos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_permissao, 'url' => ['view', 'id_permissao' => $model->id_permissao]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="permissao-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
