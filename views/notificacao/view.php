<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;
$userId = Yii::$app->user->identity->id ?? null;

$this->title = 'Notificação #' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notificacao-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_notificacao], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_notificacao], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tem certeza que deseja excluir esta notificação?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_notificacao',
            'titulo',
            'mensagem:ntext',
            'tipo',
            'data_envio',
            'lida:boolean',
            'id_cliente',
            'id_funcionario',
        ],
    ]) ?>
</div>
