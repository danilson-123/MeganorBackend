<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Cliente #' . $model->id_cliente;
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="cliente-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if ($perfil === 'gerente'): ?>
        <p>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_cliente], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_cliente], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tem certeza que deseja excluir este cliente?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_cliente',
        'nome',
        'email:email',
        'telefone',
        'data_registo',
        'ativo:boolean',
        'ultimo_acesso',
        [
            'label' => 'Número de Avaliações',
            'value' => count($model->avaliacaos),
        ],
        [
            'label' => 'Número de Carrinhos',
            'value' => count($model->carrinhos),
        ],
        [
            'label' => 'Número de Endereços',
            'value' => count($model->enderecos),
        ],
        [
            'label' => 'Número de Mensagens',
            'value' => count($model->mensagems),
        ],
        [
            'label' => 'Número de Notificações',
            'value' => count($model->notificacaos),
        ],
        [
            'label' => 'Número de Pedidos',
            'value' => count($model->pedidos),
        ],
    ],
]) ?>

</div>
