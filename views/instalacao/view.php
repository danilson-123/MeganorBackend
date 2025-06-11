<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;
$this->title = 'Instalação #' . $model->id_instalacao;
$this->params['breadcrumbs'][] = ['label' => 'Instalações', 'url' => Url::to(['instalacao/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="instalacao-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">
            <!-- Imagem -->
            <div class="col-md-4 mb-3">
                <?php if ($model->imagem): ?>
                    <?= Html::img(Yii::getAlias('@web') . '/' . $model->imagem, [
                        'class' => 'img-fluid rounded border',
                        'alt' => 'Imagem da Instalação',
                        'style' => 'max-height: 300px',
                        'loading' => 'lazy'
                    ]) ?>
                <?php else: ?>
                    <div class="alert alert-secondary text-center">
                        <i class="bi bi-image"></i> Sem imagem disponível
                    </div>
                <?php endif; ?>
            </div>

            <!-- Detalhes -->
            <div class="col-md-8">
                <h2><?= Html::encode($this->title) ?></h2>

                <table class="table table-borderless">
                    <tr>
                        <th>Id Instalação:</th>
                        <td><?= Html::encode($model->id_instalacao) ?></td>
                    </tr>
                    <tr>
                        <th>Data Agendada:</th>
                        <td>
                            <?= $model->data_agendada
                                ? Yii::$app->formatter->asDate($model->data_agendada, 'php:d/m/Y')
                                : Html::tag('span', '(não definido)', ['class' => 'text-danger']) ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><?= Html::encode($model->status) ?></td>
                    </tr>
                    <tr>
                        <th>Concluída:</th>
                        <td>
                            <?= $model->concluida
                                ? Html::tag('span', 'Sim', ['class' => 'badge bg-success'])
                                : Html::tag('span', 'Não', ['class' => 'badge bg-danger']) ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Nome do Cliente:</th>
                        <td><?= Html::encode($model->pedido->cliente->nome ?? 'Não disponível') ?></td>
                    </tr>
                    <tr>
                        <th>Email do Cliente:</th>
                        <td><?= Html::encode($model->pedido->cliente->email ?? 'Não disponível') ?></td>
                    </tr>
                </table>

                <!-- Botões -->
                <div class="mt-3">
                  <?php if (in_array($perfil, ['secretario', 'gerente']) && strtolower($model->status) !== 'concluida'): ?>
    <?= Html::a('Atualizar', ['atualizar', 'id' => $model->id_instalacao], ['class' => 'btn btn-primary me-2']) ?>
<?php endif; ?>

                    <?php if ($perfil === 'gerente'): ?>
                        <?= Html::a('Remover', ['remover', 'id' => $model->id_instalacao], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja excluir esta instalação?',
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
