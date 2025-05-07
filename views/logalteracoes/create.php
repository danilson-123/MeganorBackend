<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerentes podem criar logs.</div>";
    return;
}

$this->title = 'Criar Log de Alteração';
$this->params['breadcrumbs'][] = ['label' => 'Logs', 'url' => Url::to(['logalteracoes/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin(['id' => 'pjax-create-logalteracoes', 'enablePushState' => false]); ?>
<div class="logalteracoes-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>
