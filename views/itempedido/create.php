<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Itempedido $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'criar Item #' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itens do Pedido', 'url' => Url::to(['itempedido/index'])];
$this->params['breadcrumbs'][] = ['label' => $model->id_item, 'url' => ['view', 'id' => $model->id_item]];
$this->params['breadcrumbs'][] = 'criar';

// CLIENTE NÃO PODE ACEDER
if (in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas funcionários podem atualizar itens de pedido.</div>";
    return;
}
?>

<?php Pjax::begin(['id' => 'pjax-create-itempedido', 'enablePushState' => false]); ?>
<div class="itempedido-create">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
<?php Pjax::end(); ?>