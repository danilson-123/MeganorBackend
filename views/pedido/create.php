<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Criar Pedido';
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => Url::to(['pedido'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-pedido', 'enablePushState' => false]); ?>
<div class="pedido-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>