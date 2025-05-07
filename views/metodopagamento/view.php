<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Pagamento', 'url' => Url::to(['metodopagamento/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodopagamento-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['gerente', 'secretario'])): ?>
        <p>
        <?= Html::a('Atualizar', Url::to(['metodopagamento/atualizar', 'id' => $model->id_metodo]), ['class' => 'btn btn-primary']) ?>

<?= Html::a('Excluir', Url::to(['metodopagamento/remover', 'id' => $model->id_metodo]), [
    'class' => 'btn btn-danger',
    'data' => [
        'confirm' => 'Tem certeza que deseja excluir?',
        'method' => 'post',
    ],
]) ?>

        </p>
    <?php endif; ?>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_metodo',
        'nome',
        [
            'attribute' => 'ativo',
            'value' => $model->ativo ? 'Sim' : 'Não',
        ],
        [
            'label' => 'Total de Pedidos com este Método',
            'value' => $model->totalPedidos, // navegação ativa
        ],
    ],
]) ?>


</div>
