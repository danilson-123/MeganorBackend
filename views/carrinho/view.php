<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Carrinho $model */

$this->title = 'Carrinho #' . $model->id_carrinho;
$this->params['breadcrumbs'][] = ['label' => 'Carrinhos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="carrinho-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <!-- Nenhuma ação (update/delete) disponível -->

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_carrinho',
            'id_cliente',
            'created_at',
            'updated_at',
        ],
    ]) ?>

</div>
