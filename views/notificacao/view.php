<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use app\models\mensagem;

$perfil = Yii::$app->user->identity->perfil ?? null;
$userId = Yii::$app->user->identity->id ?? null;

$this->title = 'Notificação #' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

// Verifica se é uma notificação de resposta de mensagem
$isMensagem = $model->tipo === 'mensagem' && $model->id_referencia && in_array($perfil, ['cliente', 'cliente_profissional']);
$respostaMensagem = null;

if ($isMensagem) {
    $respostaMensagem = mensagem::findOne($model->id_referencia);
}
?>

<div class="notificacao-view container mt-4">

    <div class="card shadow p-4 rounded">
        <div class="row">
            <div class="col-md-12">
                <h2 class="fw-bold"><?= Html::encode($this->title) ?></h2>

                <table class="table table-borderless mt-4">
                    <tr>
                        <th>Título:</th>
                        <td><?= Html::encode($model->titulo) ?></td>
                    </tr>
                    <tr>
                        <th><?= $isMensagem ? 'Resposta do Funcionário' : 'Mensagem' ?>:</th>
                        <td>
                           <?= nl2br(Html::encode(
    $isMensagem && $respostaMensagem
        ? $respostaMensagem->resposta
        : $model->mensagemFormatada
)) ?>

                        </td>
                    </tr>
                    <tr>
                        <th>Tipo:</th>
                        <td><?= Html::encode($model->tipo) ?></td>
                    </tr>
                    <tr>
                        <th>Data Envio:</th>
                        <td><?= Html::encode($model->data_envio) ?></td>
                    </tr>
                    <tr>
                        <th>Lida:</th>
                        <td><?= $model->lida ? 'Sim' : 'Não' ?></td>
                    </tr>
                    <tr>
                        <th>Cliente:</th>
                        <td><?= Html::encode($model->nomeCliente ?? '---') ?></td>
                    </tr>
                    <tr>
                        <th>Funcionário:</th>
                        <td><?= Html::encode($model->nomeFuncionario ?? '---') ?></td>
                    </tr>
                </table>

                <div class="text-center mt-4">
                    <?php if (in_array($perfil, ['gerente', 'secretario'])): ?>
                        <?= Html::a('Remover', ['remover', 'id' => $model->id_notificacao], [
                            'class' => 'btn btn-danger me-2',
                            'data' => [
                                'confirm' => 'Tem certeza que deseja excluir esta notificação?',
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
