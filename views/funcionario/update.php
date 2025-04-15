<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Funcionario $model */

$this->title = $this->context->action->id === 'update'
    ? 'Criar Funcionário'
    : 'Atualizar Funcionário: ' . $model->id_funcionario;

$this->params['breadcrumbs'][] = ['label' => 'Funcionários', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="funcionario-<?= $this->context->action->id ?>">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>

