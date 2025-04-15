<?php
use yii\helpers\Html;

$this->title = 'Atualizar Instalação: ' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_instalacao, 'url' => ['view', 'id' => $model->id_instalacao]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<div class="instalacao-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
