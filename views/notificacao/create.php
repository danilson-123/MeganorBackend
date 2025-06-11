<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Criar Notificação';
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => Url::to(['notificacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-notificacao', 'enablePushState' => false]); ?>
<div class="notificacao-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>