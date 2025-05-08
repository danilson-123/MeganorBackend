<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

// CLIENTE só pode ver sua própria mensagem
if ($perfil === 'cliente' && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta mensagem.');
}

$this->title = 'Mensagem #' . $model->id_mensagem;
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => Url::to(['mensagem/index'])];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="mensagem-view">
<?php if ($model->imagem): ?>
        <div style="margin-bottom: 20px;">
            <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" alt="Imagem da mensagem" style="max-width: 300px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        </div>
    <?php endif; ?>

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', Url::to(['mensagem/atualizar', 'id' => $model->id_mensagem]), ['class' => 'btn btn-primary']) ?>
<?= Html::a('Excluir', Url::to(['mensagem/remover', 'id' => $model->id_mensagem]), [
    'class' => 'btn btn-danger',
    'data' => ['confirm' => 'Tem certeza que deseja excluir esta mensagem?', 'method' => 'post'],
]) ?>

        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_mensagem',
        [
            'label' => 'Nome do Cliente',
            'value' => $model->cliente->nome ?? 'N/D',
        ],
        'assunto',
        'conteudo:ntext',
        'data_envio',
        [
            'attribute' => 'respondido',
            'value' => $model->respondido ? 'Sim' : 'Não',
        ],
    ],
]) ?>


<?php if (in_array(Yii::$app->user->identity->perfil, ['secretario', 'gerente']) && !$model->respondido): ?>
    <p><?= Html::a('Responder', Url::to(['mensagem/responder', 'id' => $model->id_mensagem]), ['class' => 'btn btn-success']) ?>
    </p>
<?php endif; ?>


</div>
