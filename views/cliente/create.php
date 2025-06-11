<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

// Proteção redundante: se por acaso um autenticado chegou aqui
if (!Yii::$app->user->isGuest) {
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