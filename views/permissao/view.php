<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

$this->title = 'Permissão #' . $model->id_permissao;
$this->params['breadcrumbs'][] = ['label' => 'Permissões', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>

<div class="permissao-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Atualizar', Url::to(['permissao/atualizar', 'id' => $model->id_permissao]), ['class' => 'btn btn-primary']) ?>
<?= Html::a('Excluir', Url::to(['permissao/remover', 'id' => $model->id_permissao]), [
    'class' => 'btn btn-danger',
    'data' => [
        'confirm' => 'Tem certeza que deseja excluir esta permissão?',
        'method' => 'post',
    ],
]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_permissao',
            [
                'label' => 'Funcionário',
                'value' => $model->nomeFuncionario,
            ],
            'descricao',
        ],
    ]) ?>
</div>
