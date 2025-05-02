<?php

use yii\helpers\Html;
use yii\widgets\Pjax;

$this->title = 'Criar Variação de Produto';
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

?>
<?php Pjax::begin(['id' => 'pjax-create-variacao', 'enablePushState' => false]); ?>
<div class="variacaoproduto-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>