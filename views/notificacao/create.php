<?php
use yii\helpers\Html;
use yii\widgets\Pjax;

$this->title = 'Criar Notificação';
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-notificacao', 'enablePushState' => false]); ?>
<div class="notificacao-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>