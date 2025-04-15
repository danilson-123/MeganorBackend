<?php
use yii\helpers\Html;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerente ou secretário podem criar métodos de pagamento.</div>";
    return;
}

$this->title = 'Criar Método de Pagamento';
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Pagamento', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodopagamento-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
