<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Log #' . $model->id_log;
$this->params['breadcrumbs'][] = ['label' => 'Logs', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
?>

<div class="logalteracoes-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_log], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_log], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Deseja excluir este log?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_log',
            'entidade',
            'descricao:ntext',
            'data',
            [
                'label' => 'Funcionário Responsável',
                'value' => $model->funcionario->nome ?? 'N/D',
            ],
            
        ],
    ]) ?>
</div>
