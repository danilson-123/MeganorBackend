<?php

use yii\helpers\Html;
use yii\widgets\Pjax;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem adicionar itens ao carrinho.</div>";
    return;
}

$this->title = 'Adicionar Item ao Carrinho';
$this->params['breadcrumbs'][] = ['label' => 'Itens do Carrinho', 'url' => Url::to(['itemcarrinho/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php Pjax::begin(['id' => 'pjax-create-itemcarrinho', 'enablePushState' => false]); ?>
<div class="itemcarrinho-create">
    <h1><?= Html::encode($this->title) ?></h1>
    <?= $this->render('_form', ['model' => $model]) ?>
</div>
<?php Pjax::end(); ?>