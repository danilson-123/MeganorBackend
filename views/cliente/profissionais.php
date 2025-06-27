<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Cliente[] $clientes */

$this->title = 'Clientes Profissionais';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1 class="mb-4 text-center text-danger"><?= Html::encode($this->title) ?></h1>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success text-center">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php endif; ?>


<?php if (empty($clientes)): ?>
    <div class="alert alert-info text-center">Nenhum cliente profissional encontrado.</div>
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
            <th>Desconto (%)</th>
            <th style="width: 220px;">Ações</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($clientes as $cliente): ?>
        <tr>
            <td><?= Html::encode($cliente->nome) ?></td>
            <td><?= Html::encode($cliente->email) ?></td>
            <td><?= Html::encode($cliente->telefone) ?></td>
              <td><?= $cliente->nif ?: '<span class="text-muted">-</span>' ?></td>
            <td><?= Yii::$app->formatter->asDate($cliente->data_registo) ?></td>
            <td class="text-center">
                <?= $cliente->desconto_percentual ?>%
            </td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <?= Html::a('Ver', ['view', 'id' => $cliente->id_cliente], [
                        'class' => 'btn btn-outline-danger btn-sm',
                        'style' => 'white-space: nowrap; padding: 6px 14px;'
                    ]) ?>
                    <?= Html::a('Atribuir Desconto', ['cliente/desconto', 'id' => $cliente->id_cliente], [
                        'class' => 'btn btn-primary btn-sm',
                        'style' => 'white-space: nowrap; padding: 6px 14px;'
                    ]) ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
    </div>
<?php endif; ?>
