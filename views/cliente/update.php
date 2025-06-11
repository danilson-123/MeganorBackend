<?php

use yii\helpers\Html;
use yii\widgets\Pjax; 
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$ownAccount = in_array(Yii::$app->user->identity->perfil, ['cliente', 'cliente_profissional']) && Yii::$app->user->identity->id == $model->id_cliente;

if (!Yii::$app->user->identity || !$ownAccount) {
    echo "<div class='alert alert-danger'>Você não tem permissão para editar este cliente.</div>";
    return;
}


$this->title = 'Atualizar Cliente: ' . $model->id_cliente;
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => Url::to(['cliente/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_cliente, 'url' => Url::to(['cliente/view', 'id' => $model->id_cliente])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-cliente', 'enablePushState' => false]); ?>
<div class="cliente-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>