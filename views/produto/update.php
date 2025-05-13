<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Produto $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas secretários e gerentes podem atualizar produtos.</div>";
    return;
}

$this->title = 'Atualizar Produto: ' . $model->id_produto;
$this->params['breadcrumbs'][] = ['label' => 'Produtos', 'url' => Url::to(['produto'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_produto, 'url' => Url::to(['produto/' . $model->id_produto])];
$this->params['breadcrumbs'][] = 'Atualizar';
?>
<?php Pjax::begin(['id' => 'pjax-update-produto', 'enablePushState' => false]); ?>
<div class="produto-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>