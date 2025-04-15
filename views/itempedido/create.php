<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Itempedido $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Atualizar Item #' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itens do Pedido', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id' => $model->id_item]];
$this->params['breadcrumbs'][] = 'Atualizar';

// CLIENTE NÃO PODE ACEDER
if ($perfil === 'cliente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas funcionários podem atualizar itens de pedido.</div>";
    return;
}
?>

<div class="itempedido-update">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
