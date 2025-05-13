<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Funcionario $model */

$this->title = $this->context->action->id === 'update'
    ? 'Criar Funcionário'
    : 'Atualizar Funcionário: ' . $model->id_funcionario;
 $this->params['breadcrumbs'][] = ['label' => 'Funcionários', 'url' => Url::to(['funcionario/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin(['id' => 'pjax-update-funcionario', 'enablePushState' => false]); ?>
<div class="funcionario-<?= $this->context->action->id ?>">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>
