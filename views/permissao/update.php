<?php

use yii\helpers\Html;

$this->title = $this->context->action->id === 'create' ? 'Criar Permissão' : 'Atualizar Permissão: ' . $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissões', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="permissao-<?= $this->context->action->id ?>">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
