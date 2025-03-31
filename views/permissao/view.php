<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Permissao $model */

$this->title = $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissaos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="permissao-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id_permissao' => $model->id_permissao], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id_permissao' => $model->id_permissao], [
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
            'id_permissao',
            'id_funcionario',
            'descricao',
        ],
    ]) ?>

</div>
