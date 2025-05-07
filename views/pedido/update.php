<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Atualizar Pedido: ' . $model->id_pedido;
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => Url::to(['pedido'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_pedido, 'url' => Url::to(['pedido/' . $model->id_pedido])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<?php Pjax::begin(['id' => 'pjax-update-pedido', 'enablePushState' => false]); ?>
<div class="pedido-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>