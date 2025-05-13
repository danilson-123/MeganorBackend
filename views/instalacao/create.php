<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$this->title = 'Criar Instalação';
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => Url::to(['instalacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin(['id' => 'pjax-create-instalacao', 'enablePushState' => false]); ?>
<div class="instalacao-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>