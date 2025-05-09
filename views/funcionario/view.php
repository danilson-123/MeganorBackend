<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Funcionário #' . $model->id_funcionario;
$this->params['breadcrumbs'][] = ['label' => 'Funcionários', 'url' => Url::to(['funcionario/index'])];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="funcionario-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if (Yii::$app->session->hasFlash('info')): ?>
    <div class="alert alert-warning">
        <?= Yii::$app->session->getFlash('info') ?>
    </div>
<?php endif; ?>


    <p>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Atualizar', Url::to(['funcionario/atualizar', 'id' => $model->id_funcionario]), ['class' => 'btn btn-primary']) ?>

           <?= Html::a('Excluir', Url::to(['funcionario/remover', 'id' => $model->id_funcionario]), [
             'class' => 'btn btn-danger',
              'data' => ['confirm' => 'Tem certeza que deseja excluir este funcionário?', 'method' => 'post'],
              ]) ?>

        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_funcionario',
        'nome',
        'email:email',
        [
            'attribute' => 'perfil',
            'value' => function ($model) {
                return $model->displayPerfil() ?? '(perfil indefinido)';
            },
        ],
        [
            'attribute' => 'ativo',
            'value' => function ($model) {
                return $model->ativo ? 'Sim' : 'Não';
            },
        ],
    ],
]) ?>

<!-- Relações relacionadas -->
<div class="mt-4">
    <h4>Informações Relacionadas</h4>
    <ul>
        <li><strong>Logs de alterações:</strong> <?= count($model->logalteracoes) ?> registros</li>
        <li><strong>Notificações:</strong> <?= count($model->notificacaos) ?> mensagens</li>
        <li><strong>Permissões atribuídas:</strong> <?= count($model->permissaos) ?> regras</li>
    </ul>
</div>

</div>
