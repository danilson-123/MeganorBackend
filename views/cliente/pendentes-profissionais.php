<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Cliente[] $clientes */

$this->title = 'Clientes - Solicitações de Perfil Profissional';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1 class="mb-4 text-center text-danger"><?= Html::encode($this->title) ?></h1>

<?php if (empty($clientes)): ?>
    <div class="alert alert-info text-center">Nenhuma solicitação pendente.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover align-middle shadow-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>NIF</th>
                    <th>Data de Registo</th>
                    <th style="width: 220px;">Ações</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?= Html::encode($cliente->nome) ?></td>
                    <td><?= Html::encode($cliente->email) ?></td>
                    <td><?= Html::encode($cliente->telefone) ?></td>
                    <td><?= Html::encode($cliente->nif ?? '-') ?></td>
                    <td>
                        <?= $cliente->data_registo
                            ? Yii::$app->formatter->asDate($cliente->data_registo)
                            : '<span class="text-muted"><em>(não definido)</em></span>' ?>
                    </td>
                    <td class="text-center d-flex gap-1 justify-content-center">
                        <?= Html::a('Ver', ['view', 'id' => $cliente->id_cliente], [
                            'class' => 'btn btn-outline-danger btn-sm'
                        ]) ?>
                        <?= Html::a('Aprovar', ['aprovar-profissional', 'id' => $cliente->id_cliente], [
                            'class' => 'btn btn-primary btn-sm',
                            'data-method' => 'post',
                            'data-confirm' => 'Deseja aprovar este cliente como profissional?'
                        ]) ?>
                        <?= Html::a('Rejeitar', ['rejeitar-profissional', 'id' => $cliente->id_cliente], [
                            'class' => 'btn btn-secondary btn-sm',
                            'data-method' => 'post',
                            'data-confirm' => 'Tem certeza que deseja rejeitar esta solicitação?'
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
