<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

if (in_array($perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar este endereço.');
}

$this->title = 'Endereço #' . $model->id_endereco;
$this->params['breadcrumbs'][] = ['label' => 'Endereços', 'url' => Url::to(['endereco/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="endereco-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
       <?php if (in_array($perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente === $usuarioId): ?>
            <?= Html::a('Atualizar', Url::to(['endereco/atualizar', 'id' => $model->id_endereco]), ['class' => 'btn btn-primary']) ?>

<?= Html::a('Excluir', Url::to(['endereco/remover', 'id' => $model->id_endereco]), [
    'class' => 'btn btn-danger',
    'data' => ['confirm' => 'Tem certeza que deseja excluir este endereço?', 'method' => 'post'],
]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_endereco',
        [
            'label' => 'Cliente',
            'value' => function($model) {
                return $model->cliente->nome ?? '(Cliente não informado)';
            },
        ],
        'rua',
        'cidade',
        'codigo_postal',
        'pais',
        [
            'label' => 'Pedidos ligados a este endereço',
            'format' => 'raw',
            'value' => function($model) {
                if (empty($model->pedidos)) {
                    return '(Nenhum pedido associado)';
                }
                $lista = '';
                foreach ($model->pedidos as $pedido) {
                    $lista .= 'Pedido #' . Html::encode($pedido->id_pedido) . '<br>';
                }
                return $lista;
            },
        ],
    ],
]) ?>

</div>
