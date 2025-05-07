<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Atualizar Variação: ' . $model->id_variacao;
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => Url::to(['variacaoproduto'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_variacao, 'url' => Url::to(['variacaoproduto/' . $model->id_variacao])];
$this->params['breadcrumbs'][] = 'Atualizar';

?>
<?php Pjax::begin(['id' => 'pjax-update-variacao', 'enablePushState' => false]); ?>
<div class="variacaoproduto-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>