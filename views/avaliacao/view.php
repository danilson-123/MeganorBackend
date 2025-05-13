<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;


/** @var yii\web\View $this */
/** @var app\models\Avaliacao $model */

// PERFIL E USUÁRIO
$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

//BLOQUEIO: Cliente só vê sua própria avaliação
if ($perfil === 'cliente' && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta avaliação.');
}

$this->title = 'Avaliação #' . $model->id_avaliacao;
$this->params['breadcrumbs'][] = ['label' => 'Avaliações', 'url' => Url::to(['avaliacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="avaliacao-view">
<?php if ($model->imagem): ?>
    <div style="margin-bottom: 20px;">
        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" alt="Imagem da avaliação" style="max-width: 300px; border-radius: 10px;">
    </div>
<?php endif; ?>

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php
        // BOTÕES CONDICIONAIS
        if (in_array($perfil, ['secretario', 'gerente'])):
        ?>
            <?= Html::a('Atualizar', Url::to(['avaliacao/update', 'id' => $model->id_avaliacao]), ['class' => 'btn btn-primary'])?>
            <?= Html::a('Excluir', Url::to(['avaliacao/delete', 'id' => $model->id_avaliacao]), [
    'class' => 'btn btn-danger',
    'data' => ['confirm' => 'Tem certeza que deseja excluir esta avaliação?', 'method' => 'post'],
]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_avaliacao',
        [
            'label' => 'Cliente',
            'value' => $model->cliente->nome ?? '(Cliente não informado)', // <-- usando relação
        ],
        [
            'label' => 'Produto Avaliado',
            'value' => $model->variacao->produto->nome ?? '(Produto não informado)', // <-- usando relação
        ],
        'comentario:ntext',
        'nota',
        'data_avaliacao',
    ],
]) ?>

</div>
