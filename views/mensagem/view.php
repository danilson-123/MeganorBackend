<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

// CLIENTE só pode ver sua própria mensagem
if ($perfil === 'cliente' && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta mensagem.');
}

$this->title = 'Mensagem #' . $model->id_mensagem;
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="mensagem-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_mensagem], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_mensagem], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tem certeza que deseja excluir esta mensagem?',
                    'method' => 'post',
                ],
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
    <p><?= Html::a('Responder', ['responder', 'id' => $model->id_mensagem], ['class' => 'btn btn-success']) ?></p>
<?php endif; ?>


</div>
