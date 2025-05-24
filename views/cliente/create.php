<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
if (Yii::$app->user->isGuest) {
    echo "<div class='alert alert-danger'>Você precisa estar autenticado para acessar.</div>";
    return;
}

// Em create.php: permitir apenas não autenticados
if (Yii::$app->controller->action->id === 'create' && !Yii::$app->user->isGuest) {
    echo "<div class='alert alert-danger'>Apenas visitantes podem criar uma conta.</div>";
    return;
}



$this->title = 'Criar Cliente';
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => Url::to(['cliente/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-cliente', 'enablePushState' => false]); ?>
<div class="cliente-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>