<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Produto $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas secretários e gerentes podem criar produtos.</div>";
    return;
}

$this->title = 'Criar Produto';
$$this->params['breadcrumbs'][] = ['label' => 'Produtos', 'url' => Url::to(['produto'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<?php Pjax::begin(['id' => 'pjax-create-produto', 'enablePushState' => false]); ?>
<div class="produto-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
<?php Pjax::end(); ?>