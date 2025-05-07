<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Atualizar Instalação: ' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => Url::to(['instalacao/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_instalacao, 'url' => ['view', 'id' => $model->id_instalacao]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-instalacao', 'enablePushState' => false]); ?>
<div class="instalacao-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>