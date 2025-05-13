<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;
$this->title = 'Instalação #' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => Url::to(['instalacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="instalacao-view">
<?php if ($model->imagem): ?>
    <div style="margin-bottom: 20px;">
        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width:300px; border-radius: 10px;">
    </div>
<?php endif; ?>

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', Url::to(['instalacao/atualizar', 'id' => $model->id_instalacao]), ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Excluir', Url::to(['instalacao/remover', 'id' => $model->id_instalacao]),[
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
