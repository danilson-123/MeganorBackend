<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerentes podem editar logs.</div>";
    return;
}

$this->title = 'Atualizar Log: ' . $model->id_log;
$this->params['breadcrumbs'][] = ['label' => 'Logs', 'url' => Url::to(['logalteracoes/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_log, 'url' => Url::to(['logalteracoes/view', 'id' => $model->id_log])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<?php Pjax::begin(['id' => 'pjax-update-logalteracoes', 'enablePushState' => false]); ?>
<div class="logalteracoes-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>