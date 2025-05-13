<?php
use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;
if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas gerente ou secretário podem criar métodos de pagamento.</div>";
    return;
}

$this->title = 'Criar Método de Pagamento';
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Pagamento', 'url' => Url::to(['metodopagamento/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-metodopagamento', 'enablePushState' => false]); ?>
<div class="metodopagamento-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
<?php Pjax::end(); ?>