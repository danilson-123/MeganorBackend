<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

if (!in_array($perfil, ['cliente', 'cliente_profissional'])) {
    echo "<div class='alert alert-danger'>Acesso negado. Apenas clientes podem visualizar itens do carrinho.</div>";
    return;
}

$this->title = 'Item #' . $model->id_item;
$this->params['breadcrumbs'][] = ['label' => 'Itens do Carrinho', 'url' => Url::to(['itemcarrinho/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="itemcarrinho-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
    <?= Html::a('Atualizar', Url::to(['itemcarrinho/atualizar', 'id' => $model->id_item]), ['class' => 'btn btn-primary']) ?>

<?= Html::a('Remover', Url::to(['itemcarrinho/remover', 'id' => $model->id_item]), [
    'class' => 'btn btn-danger',
    'data' => [
        'confirm' => 'Tem certeza que deseja remover este item do carrinho?',
        'method' => 'post',
    ],
]) ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_item',
        [
            'label' => 'Cliente',
            'value' => $model->carrinho->cliente->nome ?? 'Não encontrado',
        ],
        [
            'label' => 'Produto',
            'value' => $model->variacao->produto->nome ?? 'Não encontrado',
        ],
        [
            'label' => 'Variação',
            'value' => $model->variacao->descricao ?? 'Não encontrado',
        ],
        'quantidade',
    ],
]) ?>

</div>
