<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Metodoenvio $model */

$this->title = 'Detalhes: ' . $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Envio', 'url' => Url::to(['metodoenvio/index'])];
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<div class="metodoenvio-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Atualizar', Url::to(['metodoenvio/atualizar', 'id' => $model->id_envio]), ['class' => 'btn btn-primary']) ?>

<?= Html::a('Excluir', Url::to(['metodoenvio/remover', 'id' => $model->id_envio]), [
    'class' => 'btn btn-danger',
    'data' => [
        'confirm' => 'Tem certeza que deseja excluir este método de envio?',
        'method' => 'post',
    ],
]) ?>

        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_envio',
            'nome',
            'prazo_estimado',
            [
                'attribute' => 'ativo',
                'value' => $model->ativo ? 'Sim' : 'Não',
            ],
            [
                'label' => 'Total de Pedidos Associados',
                'value' => $model->totalPedidos, // usa o getter criado
            ],
            
        ],
    ]) ?>

</div>
