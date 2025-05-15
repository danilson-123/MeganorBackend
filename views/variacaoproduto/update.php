<?php

use yii\helpers\Html;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar variações.</div>";
    return;
}

$this->title = false;
$this->params['breadcrumbs'] = [];
?>

<?php Pjax::begin(['id' => 'pjax-update-variacao', 'enablePushState' => false]); ?>
<div class="variacaoproduto-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
<?php Pjax::end(); ?>
