<?php
use yii\helpers\Html;

$this->title = 'Criar Instalação';
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="instalacao-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
