<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use app\models\Variacaoproduto;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = $model->produto->nome ?? 'Variação #' . $model->id_variacao;
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => ['variacaoproduto/index']];
$this->params['breadcrumbs'][] = $this->title;

// Obter todas as variações do mesmo produto
$variacoesDoProduto = Variacaoproduto::find()
    ->where(['id_produto' => $model->id_produto])
    ->all();

$coresDisponiveis = ArrayHelper::getColumn(
    Variacaoproduto::find()->where([
        'id_produto' => $model->id_produto,
        'ativo' => 1
    ])->all(),
    'cor'
);
?>

<div class="variacaoproduto-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">

            <div class="col-md-4 mb-3">
                <?php if ($model->produto && $model->produto->imagem): ?>
                    <?= Html::img(Yii::getAlias('@web') . '/' . $model->produto->imagem, [
                        'class' => 'img-fluid rounded border',
                        'alt' => $model->produto->nome,
                        'style' => 'max-height: 300px',
                        'loading' => 'lazy'
                    ]) ?>
                <?php else: ?>
                    <div class="alert alert-secondary text-center">
                        <i class="bi bi-image"></i> Sem imagem disponível
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <h2><?= Html::encode($this->title) ?></h2>
                <p class="text-muted">
                    <?= Html::encode("Variação do produto: {$model->produto->nome} - {$model->produto->descricao}") ?>
                </p>

                <table class="table table-borderless">
                    <tr>
                        <th>Cores disponíveis:</th>
                        <td><?= implode(', ', array_map([Html::class, 'encode'], $coresDisponiveis)) ?></td>
                    </tr>
                </table>

                <?php if ($model->manual_instrucao || $model->video_instalacao): ?>
                    <div class="mt-4">
                        <?php if ($model->manual_instrucao): ?>
                            <p><strong><i class="bi bi-file-earmark-pdf"></i> Manual:</strong>
                                <?= Html::a(
                                    'Abrir Manual de Instalação',
                                    Yii::getAlias('@web') . '/' . ltrim($model->manual_instrucao, '/'),
                                    ['target' => '_blank', 'class' => 'link-primary']
                                ) ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($model->video_instalacao): ?>
                            <p><strong><i class="bi bi-camera-video"></i> Vídeo:</strong>
                                <?php if ($model->video_tipo === 'vimeo'): ?>
                                    <?= Html::a(
                                        'Assistir no Vimeo',
                                        $model->video_instalacao,
                                        ['target' => '_blank', 'class' => 'link-primary']
                                    ) ?>
                                <?php else: ?>
                                    <?= Html::a(
                                        'Assistir Vídeo',
                                        Yii::getAlias('@web') . '/' . ltrim($model->video_instalacao, '/'),
                                        ['target' => '_blank', 'class' => 'link-primary']
                                    ) ?>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="mt-3 d-flex gap-2">
                    <?php if (in_array($perfil, ['gerente', 'secretario'])): ?>
                        <?= Html::a('Atualizar Variação', ['update', 'id' => $model->id_variacao], ['class' => 'btn btn-primary']) ?>
                    <?php endif; ?>

                    <?php if ($perfil === 'gerente'): ?>
                        <?= Html::a('Remover', ['delete', 'id' => $model->id_variacao], [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => 'Tem certeza de que deseja remover esta variação?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    <?php endif; ?>

                    <?= Html::a('Voltar à Lista', ['index'], ['class' => 'btn btn-secondary']) ?>
                </div>

            </div>
        </div>
    </div>
</div>
