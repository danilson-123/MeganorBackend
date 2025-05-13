<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Atualizar Notificação: ' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => Url::to(['notificacao/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_notificacao, 'url' => Url::to(['notificacao/' . $model->id_notificacao])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<?php Pjax::begin(['id' => 'pjax-update-notificacao', 'enablePushState' => false]); ?>
<div class="notificacao-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>