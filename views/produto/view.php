<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Produtos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="produto-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (in_array($perfil, ['secretario', 'gerente'])): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_produto], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_produto], [
                'class' => 'btn btn-danger',
                'data' => ['confirm' => 'Tem certeza que deseja excluir este produto?', 'method' => 'post'],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_produto',
        'nome',
        'marca',
        'descricao:ntext',
        'preco',
        'stock',
        [
            'label' => 'Categoria',
            'value' => $model->categoria->nome ?? 'Sem categoria',
        ],
        'created_at',
        'updated_Sat',
    ],
]) ?>


</div>
