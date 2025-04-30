<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;
$this->title = 'Instalação #' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="instalacao-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_instalacao], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_instalacao], [
                'class' => 'btn btn-danger',
                'data' => ['confirm' => 'Tem certeza que deseja excluir esta instalação?', 'method' => 'post'],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_instalacao',
        'data_agendada',
        'status',
        'concluida:boolean',

        // Propriedade de navegação avançada
        [
            'label' => 'Nome do Cliente',
            'value' => $model->pedido->cliente->nome ?? 'Não disponível',
        ],
        [
            'label' => 'Email do Cliente',
            'value' => $model->pedido->cliente->email ?? 'Não disponível',
        ],
    ],
]) ?>

</div>
