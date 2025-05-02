<?php

use yii\helpers\Html;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\Itempedido $model */

$this->title = 'Update Itempedido: ' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itempedidos', 'url' => ['index']];

$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id' => $model->id_item]];

$this->params['breadcrumbs'][] = 'Update';
?>
<?php Pjax::begin(['id' => 'pjax-update-itempedido', 'enablePushState' => false]); ?>
<div class="itempedido-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>