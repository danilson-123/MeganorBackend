<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */

$this->title = $this->context->action->id === 'create'
    ? 'Criar Método de Envio'
    : 'Atualizar Método de Envio: ' . $model->nome;

$this->params['breadcrumbs'][] = ['label' => 'Métodos de Envio', 'url' => Url::to(['metodoenvio/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-metodoenvio', 'enablePushState' => false]); ?>
<div class="metodoenvio-<?= $this->context->action->id ?>">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
<?php Pjax::end(); ?>