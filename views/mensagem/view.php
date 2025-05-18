<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Mensagem $model */

$perfil = Yii::$app->user->identity->perfil ?? null;
$usuarioId = Yii::$app->user->identity->id ?? null;

// CLIENTE só pode ver a própria mensagem
if ($perfil === 'cliente' && $model->id_cliente !== $usuarioId) {
    throw new \yii\web\ForbiddenHttpException('Você não tem permissão para visualizar esta mensagem.');
}

$this->title = 'Mensagem #' . $model->id_mensagem;
$this->params['breadcrumbs'][] = ['label' => 'Mensagens', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="mensagem-view container mt-4">

    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">
                <h2 class="fw-bold"><?= Html::encode($this->title) ?></h2>

                <?php if ($model->imagem): ?>
                    <div class="my-3 text-center">
                        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" alt="Imagem" class="img-fluid rounded border" style="max-height: 300px;">
                    </div>
                <?php endif; ?>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>ID Mensagem:</th>
                        <td><?= Html::encode($model->id_mensagem) ?></td>
                    </tr>
                    <tr>
                        <th>Nome do Cliente:</th>
                        <td><?= Html::encode($model->cliente->nome ?? '---') ?></td>
                    </tr>
                    <tr>
                        <th>Assunto:</th>
                        <td><?= Html::encode($model->assunto) ?></td>
                    </tr>
                    <tr>
                        <th>Conteúdo:</th>
                        <td><?= nl2br(Html::encode($model->conteudo)) ?></td>
                    </tr>
                    <tr>
                        <th>Data Envio:</th>
                        <td>
                            <?= $model->data_envio
                                ? Yii::$app->formatter->asDatetime($model->data_envio, 'php:Y-m-d H:i:s')
                                : Html::tag('span', '(não definido)', ['class' => 'text-muted']) ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Respondido:</th>
                        <td><?= $model->respondido ? 'Sim' : 'Não' ?></td>
                    </tr>
                </table>

                <!-- Botões -->
                <div class="text-center mt-4">
                    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
                       
                        <?= Html::a('Remover', ['remover', 'id' => $model->id_mensagem], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja excluir esta mensagem?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    <?php endif; ?>
                    <?= Html::a('Voltar à Lista', ['index'], ['class' => 'btn btn-secondary']) ?>
                </div>

                <?php if (in_array($perfil, ['secretario', 'gerente']) && !$model->respondido): ?>
                    <div class="text-center mt-3">
                        <?= Html::a('Responder', ['responder', 'id' => $model->id_mensagem], ['class' => 'btn btn-success']) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
