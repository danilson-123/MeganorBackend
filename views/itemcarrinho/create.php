<?php

use yii\helpers\Html;

$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'cliente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem adicionar itens ao carrinho.</div>";
    return;
}

$this->title = 'Adicionar Item ao Carrinho';
$this->params['breadcrumbs'][] = ['label' => 'Itens do Carrinho', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="itemcarrinho-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
