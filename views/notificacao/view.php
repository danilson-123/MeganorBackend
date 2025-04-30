<?php
use yii\helpers\Html;
use app\models\mensagem;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;
$userId = Yii::$app->user->identity->id ?? null;

$this->title = 'Notificação #' . $model->id_notificacao;
$this->params['breadcrumbs'][] = ['label' => 'Notificações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="notificacao-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
        <p>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_notificacao], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_notificacao], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Tem certeza que deseja excluir esta notificação?',
                    'method' => 'post',
                ],
            ]) ?>
        </p>
    <?php endif; ?>

    <?php
// Verifica se é uma notificação de resposta de mensagem
$isMensagem = $model->tipo === 'mensagem' && $model->id_referencia && $perfil === 'cliente';

// Busca a mensagem se aplicável
$respostaMensagem = null;
if ($isMensagem) {
    $respostaMensagem = Mensagem::findOne($model->id_referencia);
}
?>

<?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        //'id_notificacao',
        'titulo',
        [
            'label' => $isMensagem ? 'Resposta do Funcionário' : 'Mensagem',
            'format' => 'ntext',
            'value' => $isMensagem && $respostaMensagem ? $respostaMensagem->resposta : $model->mensagem,
        ],
        'tipo',
        'data_envio',
        'lida:boolean',
        //'id_cliente',
        //'id_funcionario',
        [
            'label' => 'Cliente',
            'value' => $model->nomeCliente ?? '---',
        ],
        [
            'label' => 'Funcionário',
            'value' => $model->nomeFuncionario ?? '---',
        ],
        
    ],
]) ?>

</div>
