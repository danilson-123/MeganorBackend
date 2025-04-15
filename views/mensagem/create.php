<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

// Apenas CLIENTE pode aceder ao formulário de criação
if ($perfil !== 'cliente') {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem enviar mensagens.</div>";
    return;
}

$this->title = 'Nova Mensagem';
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="mensagem-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
