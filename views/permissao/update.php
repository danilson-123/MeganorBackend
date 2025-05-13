<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = $this->context->action->id === 'create' ? 'Criar Permissão' : 'Atualizar Permissão: ' . $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissões', 'url' =>Url::to(['permissao'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-update-permissao', 'enablePushState' => false]); ?>
<div class="permissao-<?= $this->context->action->id ?>">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>