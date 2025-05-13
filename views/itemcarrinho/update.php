<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Atualizar Item: ' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itens do Carrinho', 'url' => Url::to(['itemcarrinho/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => Url::to(['itemcarrinho/view', 'id' => $model->id_item])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-itemcarrinho', 'enablePushState' => false]); ?>
<div class="itemcarrinho-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>