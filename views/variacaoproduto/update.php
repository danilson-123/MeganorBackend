<?php

use yii\helpers\Html;
use yii\widgets\Pjax;

/** @var \app\models\Variacaoproduto $model */
/** @var \app\models\Variacaoproduto[] $outrasVariacoes */

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['gerente', 'secretario'])) {
    echo "<div class='alert alert-danger text-center mt-5'>Acesso negado. Apenas funcionários podem editar variações.</div>";
    return;
}

$this->title = 'Atualizar Variação';
$this->params['breadcrumbs'] = [];
?>

<?php Pjax::begin(['id' => 'pjax-update-variacao', 'enablePushState' => false]); ?>

<div class="variacaoproduto-update">
    <?= $this->render('_form', [
        'model' => $model,
        'outrasVariacoes' => $outrasVariacoes, // necessário para exibir os checkboxes no form
    ]) ?>
</div>

<?php Pjax::end(); ?>