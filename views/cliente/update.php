<?php

use yii\helpers\Html;
use yii\widgets\Pjax; 

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
if ($perfil !== 'gerente') {
    echo "<div class='alert alert-danger'>Apenas o gerente pode editar clientes.</div>";
    return;
}

$this->title = 'Atualizar Cliente: ' . $model->id_cliente;
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_cliente, 'url' => ['view', 'id' => $model->id_cliente]];
$this->params['breadcrumbs'][] = 'Atualizar';
?>

<?php Pjax::begin(['id' => 'pjax-update-cliente', 'enablePushState' => false]); ?>
<div class="cliente-update">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>