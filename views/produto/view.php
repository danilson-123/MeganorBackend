<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Produto;

$perfil = Yii::$app->user->identity->perfil ?? null;
$cliente = Yii::$app->user->identity->cliente ?? null;

$this->title = $model->nome;
\yii\web\YiiAsset::register($this);
?>

<div class="card shadow p-4 rounded">
    <div class="row">
        <div class="col-md-4 mb-3 position-relative">
            <?php if ($model->em_promocao): ?>
                <span class="badge badge-success position-absolute" style="top: 10px; left: 10px; background-color: #28a745; font-size: 0.9rem; padding: 0.4rem 0.6rem; border-radius: 0.5rem;">
                    🔥 EM PROMOÇÃO
                </span>
            <?php endif; ?>

            <?php if ($model->imagem): ?>
                <?= Html::img(Yii::getAlias('@web') . '/' . $model->imagem, [
                    'class' => 'img-fluid rounded border',
                    'alt' => $model->nome,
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
            <h2><?= Html::encode($model->nome) ?></h2>
            <p class="text-muted"><?= nl2br(Html::encode($model->descricao)) ?></p>

            <table class="table table-borderless">
                <tr>
                    <th>Marca:</th>
                    <td><?= Html::encode($model->marca ?? '-') ?></td>
                </tr>

                <?php if ($model->categoria && $model->categoria->preco_opcional): ?>
                    <tr>
                        <th>Preço:</th>
                        <td><span class="text-warning fw-bold">Sob consulta</span></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <th>Preço base:</th>
                        <td>€ <?= number_format($model->preco, 2, ',', '.') ?></td>
                    </tr>

                    <?php if ($model->desconto_base > 0): ?>
                        <tr>
                            <th>Desconto base:</th>
                            <td><span class="text-success"><?= number_format($model->desconto_base, 0) ?>%</span></td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($model->em_promocao && $model->percentual_desconto > 0): ?>
                        <tr>
                            <th>Desconto promocional:</th>
                            <td><span class="text-warning"><?= number_format($model->percentual_desconto, 0) ?>%</span></td>
                        </tr>
                    <?php endif; ?>

                    <?php if ($cliente && $cliente->desconto_percentual > 0): ?>
                        <tr>
                            <th>Desconto do cliente:</th>
                            <td><span class="text-info"><?= number_format($cliente->desconto_percentual, 0) ?>%</span></td>
                        </tr>
                    <?php endif; ?>

                    <?php
                        $precoFinal = $model->getPrecoFinal($cliente);
                        $precoSemIva = $precoFinal / (1 + Produto::IVA_PERCENTUAL / 100);
                        $valorIva = $precoFinal - $precoSemIva;
                    ?>

                    <tr>
                        <th>IVA (<?= Produto::IVA_PERCENTUAL ?>%):</th>
                        <td>€ <?= number_format($valorIva, 2, ',', '.') ?></td>
                    </tr>

                    <tr>
                        <th>Preço final:</th>
                        <td><strong class="text-primary fs-5">€ <?= number_format($precoFinal, 2, ',', '.') ?></strong></td>
                    </tr>
                <?php endif; ?>

                <tr>
                    <th>Disponibilidade:</th>
                    <td>
                        <?php if ($model->disponivel): ?>
                            <span class="badge bg-success">Disponível</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Indisponível</span>
                        <?php endif; ?>
                    </td>
                </tr>

                <tr>
                    <th>Categoria:</th>
                    <td><?= $model->categoria->nome ?? 'Sem categoria' ?></td>
                </tr>

                <tr>
                    <th>Criado em:</th>
                    <td><?= Yii::$app->formatter->asDatetime($model->created_at) ?></td>
                </tr>

                <tr>
                    <th>Atualizado em:</th>
                    <td><?= Yii::$app->formatter->asDatetime($model->updated_at) ?></td>
                </tr>
            </table>

            <div class="mt-3">
                <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
                    <?= Html::a('Atualizar Produto', ['update', 'id' => $model->id_produto], ['class' => 'btn btn-primary me-2']) ?>
                    <?= Html::a('Remover', ['delete', 'id' => $model->id_produto], [
                        'class' => 'btn btn-danger',
                        'data' => [
                            'confirm' => 'Tem a certeza que deseja remover este produto?',
                            'method' => 'post',
                        ],
                    ]) ?>
                <?php endif; ?>
                <?= Html::a('Voltar à Lista', ['index'], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>
    </div>
</div>

<style>
    .text-decoration-line-through {
        text-decoration: line-through;
    }
    .fw-bold {
        font-weight: bold;
    }
    th {
        width: 180px;
    }
    .table td, .table th {
        vertical-align: middle;
    }
    .fs-5 {
        font-size: 1.2rem;
    }
</style>
