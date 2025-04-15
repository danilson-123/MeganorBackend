<?php
use yii\helpers\Html;

$this->title = 'Atualizar Notificação: ' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->id_notificacao;
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<div class="notificacao-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
