<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;
$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Envio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="metodoenvio-view container mt-4">

    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">
                <h2 class="fw-bold"><?= Html::encode($this->title) ?></h2>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>ID Envio:</th>
                        <td><?= Html::encode($model->id_envio) ?></td>
                    </tr>
                    <tr>
                        <th>Nome:</th>
                        <td><?= Html::encode($model->nome) ?></td>
                    </tr>
                    <tr>
                        <th>Prazo Estimado:</th>
                        <td><?= Html::encode($model->prazo_estimado) ?></td>
                    </tr>
                    <tr>
                        <th>Ativo:</th>
                        <td><?= $model->ativo ? 'Sim' : 'Não' ?></td>
                    </tr>
                    <tr>
                        <th>Total de Pedidos Associados:</th>
                        <td><?= $model->totalPedidos ?></td>
                    </tr>
                </table>

                <!-- Botões centralizados -->
                <div class="text-center mt-4">
                    <?php if ($perfil === 'gerente'): ?>
                        <?= Html::a('Atualizar', ['atualizar', 'id' => $model->id_envio], ['class' => 'btn btn-primary me-2']) ?>
                        <?= Html::a('Remover', ['remover', 'id' => $model->id_envio], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja excluir este método de envio?',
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
