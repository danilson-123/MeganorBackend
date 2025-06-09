<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Categorias', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="categoria-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">
                <h2><?= Html::encode($model->nome) ?></h2>
                <p class="text-muted"><?= nl2br(Html::encode($model->descricao)) ?></p>

                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td><?= Html::encode($model->id_categoria) ?></td>
                    </tr>
                    <tr>
                        <th>Visualizações:</th>
                        <td><?= Html::encode($model->views) ?></td>
                    </tr>
                    <tr>
                        <th>Produtos da Categoria:</th>
                        <td>
                            <?php if (empty($model->produtos)): ?>
                                <span class="text-muted">(Nenhum produto cadastrado)</span>
                            <?php else: ?>
                                <ul class="mb-0">
                                    <?php foreach ($model->produtos as $produto): ?>
                                        <li><?= Html::encode($produto->nome) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <!-- Botões centralizados -->
                <div class="mt-4 text-center">
                  <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
    <?= Html::a('Atualizar Categoria', ['atualizar', 'id' => $model->id_categoria], ['class' => 'btn btn-primary me-2']) ?>

    <?php if (strtolower($model->nome) === 'promoções'): ?>
    <?= Html::a('Gerir Promoções', ['gerir-promocoes', 'id' => $model->id_categoria], ['class' => 'btn btn-outline-dark me-2']) ?>
<?php endif; ?>

    
    <?php if (strtolower($model->nome) === 'promoções'): ?>
        <?= Html::a(
            $model->promo_ativa ? 'Desativar Promoções' : 'Ativar Promoções',
            ['toggle-promocao', 'id' => $model->id_categoria],
            ['class' => $model->promo_ativa ? 'btn btn-warning me-2' : 'btn btn-success me-2']
        ) ?>
    <?php endif; ?>

    <?= Html::a('Eliminar', ['eliminar', 'id' => $model->id_categoria], [
        'class' => 'btn btn-danger me-2',
        'data' => [
            'confirm' => 'Tem certeza que deseja eliminar esta categoria?',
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

<style>
.table th {
    width: 200px;
}
.card h2 {
    color: #dc3545;
    font-weight: bold;
    text-transform: uppercase;
}
</style>
