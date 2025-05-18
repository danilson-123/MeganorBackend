<?php

use yii\helpers\Html;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Funcionário #' . $model->id_funcionario;
$this->params['breadcrumbs'][] = ['label' => 'Funcionários', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="funcionario-view container mt-4">
    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">
                <h2><?= Html::encode($this->title) ?></h2>

                <table class="table table-borderless mt-3">
                    <tr>
                        <th>ID Funcionário:</th>
                        <td><?= Html::encode($model->id_funcionario) ?></td>
                    </tr>
                    <tr>
                        <th>Nome:</th>
                        <td><?= Html::encode($model->nome) ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?= Html::mailto($model->email) ?></td>
                    </tr>
                    <tr>
                        <th>Perfil:</th>
                        <td><?= Html::encode($model->displayPerfil() ?? '(perfil indefinido)') ?></td>
                    </tr>
                    <tr>
                        <th>Ativo:</th>
                        <td><?= $model->ativo ? 'Sim' : 'Não' ?></td>
                    </tr>
                </table>

                <!-- Informações Relacionadas -->
                <h5 class="mt-4 fw-bold text-dark">Informações Relacionadas</h5>
                <ul>
                    <li><strong>Logs de alterações:</strong> <?= count($model->logalteracoes) ?> registros</li>
                    <li><strong>Notificações:</strong> <?= count($model->notificacaos) ?> mensagens</li>
                    <li><strong>Permissões atribuídas:</strong> <?= count($model->permissaos) ?> regras</li>
                </ul>

                <!-- Botões -->
                <div class="mt-4 text-center">
                    <?php if ($perfil === 'gerente'): ?>
                        <?= Html::a('Atualizar', ['atualizar', 'id' => $model->id_funcionario], ['class' => 'btn btn-primary me-2']) ?>
                        <?= Html::a('Eliminar', ['remover', 'id' => $model->id_funcionario], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja eliminar este funcionário?',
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
