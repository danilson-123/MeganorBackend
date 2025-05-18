<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Permissão #' . $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissões', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="permissao-view container mt-4">
    <div class="card shadow p-4 rounded" style="border: 2px solid black;">
        <div class="row">
            <div class="col-md-12">
                <h2 class="text-danger text-uppercase fw-bold mb-4">
                    <?= Html::encode($this->title) ?>
                </h2>

                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td><?= Html::encode($model->id_permissao) ?></td>
                    </tr>
                    <tr>
                        <th>Funcionário:</th>
                        <td><?= Html::encode($model->funcionario->nome ?? '(não definido)') ?></td>
                    </tr>
                    <tr>
                        <th>Descrição:</th>
                        <td><?= Html::encode($model->descricao) ?></td>
                    </tr>
                </table>

                <div class="mt-4 text-center">
                    <?php if ($perfil === 'gerente'): ?>
                        <?= Html::a('Atualizar', ['atualizar', 'id' => $model->id_permissao], ['class' => 'btn btn-primary me-2']) ?>
                        <?= Html::a('Excluir', ['remover', 'id' => $model->id_permissao], [
                            'class' => 'btn btn-danger',
                            'data' => ['confirm' => 'Tem certeza que deseja excluir esta permissão?', 'method' => 'post'],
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
    font-weight: bold;
}
</style>
