<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Carrinho $model */

$this->title = 'Atualizar Carrinho';
$this->params['breadcrumbs'][] = ['label' => 'Carrinhos', 'url' => Url::to(['carrinho/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-update-carrinho', 'enablePushState' => false]); ?>
<div class="carrinho-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
<?php Pjax::end(); ?>