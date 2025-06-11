<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Avaliacao $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

if (in_array($perfil, ['cliente', 'cliente_profissional']) && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta avaliação.');
}

$this->title = 'Avaliação #' . $model->id_avaliacao;
$this->params['breadcrumbs'][] = ['label' => 'Avaliações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="avaliacao-view container mt-4">

    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">

                <h2 class="fw-bold"><?= Html::encode($this->title) ?></h2>

                <?php if ($model->imagem): ?>
                    <div class="mb-3 text-center">
                        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" alt="Imagem da avaliação" style="max-width: 300px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
                    </div>
                <?php endif; ?>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>Id Avaliacao</th>
                        <td><?= Html::encode($model->id_avaliacao) ?></td>
                    </tr>
                    <tr>
                        <th>Cliente</th>
                        <td><?= Html::encode($model->cliente->nome ?? '(Cliente não informado)') ?></td>
                    </tr>
                    <tr>
                        <th>Produto Avaliado</th>
                        <td><?= Html::encode($model->variacao->produto->nome ?? '(Produto não informado)') ?></td>
                    </tr>
                    <tr>
                        <th>Comentario</th>
                        <td><?= Html::encode($model->comentario) ?></td>
                    </tr>
                    <tr>
                        <th>Nota</th>
                        <td><?= Html::encode($model->nota) ?></td>
                    </tr>
                    <tr>
                        <th>Data Avaliacao</th>
                        <td>
                            <?= $model->data_avaliacao
                                ? Yii::$app->formatter->asDatetime($model->data_avaliacao, 'php:Y-m-d H:i:s')
                                : Html::tag('span', '(não definido)', ['class' => 'text-muted']) ?>
                        </td>
                    </tr>
                </table>

                <div class="text-center mt-4">
                    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
                       
                        <?= Html::a('Excluir', ['delete', 'id' => $model->id_avaliacao], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja excluir esta avaliação?',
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
