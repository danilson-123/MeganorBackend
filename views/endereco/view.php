<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Endereco $model */

$this->title = $model->id_endereco;
$this->params['breadcrumbs'][] = ['label' => 'Enderecos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="endereco-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_endereco' => $model->id_endereco], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_endereco' => $model->id_endereco], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_endereco',
            'id_cliente',
            'rua',
            'cidade',
            'codigo_postal',
            'pais',
        ],
    ]) ?>

</div>
