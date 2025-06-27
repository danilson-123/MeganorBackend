<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Cliente #' . $model->id_cliente;
$this->params['breadcrumbs'][] = ['label' => 'Clientes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="cliente-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-12">
                <h2 class="text-uppercase fw-bold" style="color: #000;">
                    <?= Html::encode($this->title) ?>
                </h2>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>ID Cliente:</th>
                        <td><?= $model->id_cliente ?></td>
                    </tr>
                    <tr>
                        <th>Nome:</th>
                        <td><?= Html::encode($model->nome) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= Html::encode($model->email) ?></td>
                    </tr>
                    <tr>
                        <th>Telefone:</th>
                        <td><?= Html::encode($model->telefone) ?></td>
                    </tr>
                    <tr>
                   <th>NIF:</th>
                    <td>
                    <?= $model->nif ? Html::encode($model->nif) : '<span class="text-muted">Não informado</span>' ?>
                    </td>
                    </tr>

                    <tr>
                        <th>Data de Registo:</th>
                        <td><?= Yii::$app->formatter->asDatetime($model->data_registo) ?></td>
                    </tr>
                    <tr>
                        <th>Ativo:</th>
                        <td><?= $model->ativo ? 'Sim' : 'Não' ?></td>
                    </tr>
                    <tr>
                        <th>Último Acesso:</th>
                        <td><?= $model->ultimo_acesso ? Yii::$app->formatter->asDatetime($model->ultimo_acesso) : '-' ?></td>
                    </tr>
                    <tr>
                        <th>Endereço:</th>
                        <td>
                            <?php
                            $end = $model->enderecos[0] ?? null;
                            echo $end
                                ? Html::encode("{$end->rua}, {$end->cidade} - {$end->codigo_postal}, {$end->pais}")
                                : '<span class="text-muted">Sem endereço registado</span>';
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Número de Avaliações:</th>
                        <td><?= count($model->avaliacaos) ?></td>
                    </tr>
                    <tr>
                        <th>Número de Carrinhos:</th>
                        <td><?= count($model->carrinhos) ?></td>
                    </tr>
                    <tr>
                        <th>Número de Mensagens:</th>
                        <td><?= count($model->mensagems) ?></td>
                    </tr>
                    <tr>
                        <th>Número de Notificações:</th>
                        <td><?= count($model->notificacaos) ?></td>
                    </tr>
                    <tr>
                        <th>Número de Pedidos:</th>
                        <td><?= count($model->pedidos) ?></td>
                    </tr>
                </table>

                <div class="text-center mt-4">
                    <?= Html::a('Voltar à Lista', ['index'], ['class' => 'btn btn-secondary px-4 py-2 fw-bold']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    width: 250px;
    color: #000;
    font-weight: bold;
}
.table td {
    color: #333;
}
</style>
