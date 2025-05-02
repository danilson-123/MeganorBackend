<?php
use yii\helpers\Html;
use yii\widgets\Pjax;

$this->title = 'Atualizar Método: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Pagamento', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-update-metodopagamento', 'enablePushState' => false]); ?>
<div class="metodopagamento-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', ['model' => $model]) ?>

</div>
<?php Pjax::end(); ?>