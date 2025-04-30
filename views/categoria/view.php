<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Categorias', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="categoria-view">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Atualizar', ['update', 'id' => $model->id_categoria], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Eliminar', ['delete', 'id' => $model->id_categoria], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tem certeza que deseja eliminar esta categoria?',
                'method' => 'post',
            ],
        ]) ?>
    </p>
    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
        'id_categoria',
        'nome',
        'descricao:ntext',
        [
            'label' => 'Produtos da Categoria',
            'format' => 'raw',
            'value' => function($model) {
                if (empty($model->produtos)) {
                    return '(Nenhum produto cadastrado)';
                }
                $lista = '';
                foreach ($model->produtos as $produto) {
                    $lista .= Html::encode($produto->nome) . '<br>';
                }
                return $lista;
            },
        ],
    ],
]) ?>

</div>
