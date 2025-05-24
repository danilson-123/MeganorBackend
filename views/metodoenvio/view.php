<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Funcionario;
use app\models\Permissao;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Métodos de Envio', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Recupera o usuário logado com permissões
$usuario = Funcionario::find()
    ->with('permissaos')
    ->where(['id_funcionario' => Yii::$app->user->identity->id])
    ->one();

$perfil = $usuario->perfil ?? null;
$permiteAtualizar = $usuario && $usuario->temPermissao(Permissao::METODOENVIO_ATUALIZAR);
$permiteEliminar = $usuario && $usuario->isPerfilGerente();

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
                    <?php if ($permiteAtualizar): ?>
                        <?= Html::a('Atualizar', ['update', 'id' => $model->id_envio], ['class' => 'btn btn-primary me-2']) ?>
                    <?php endif; ?>

                    <?php if ($permiteEliminar): ?>
                        <?= Html::a('Remover', ['delete', 'id' => $model->id_envio], [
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

<style>
.card h2 {
    color: #dc3545;
    font-weight: bold;
    text-transform: uppercase;
}
.table th {
    width: 220px;
    color: #000;
}
.table td {
    color: #333;
}
</style>
