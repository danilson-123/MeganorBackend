<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Criar Variação de Produto';
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => Url::to(['variacaoproduto'])];
$this->params['breadcrumbs'][] = $this->title;

?>
<?php Pjax::begin(['id' => 'pjax-create-variacao', 'enablePushState' => false]); ?>
<div class="variacaoproduto-create">
    

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>