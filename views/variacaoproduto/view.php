<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Variação #' . $model->id_variacao;
$this->params['breadcrumbs'][] = ['label' => 'Variações', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="variacaoproduto-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if ($perfil === 'gerente'): ?>
            <?= Html::a('Atualizar', ['update', 'id' => $model->id_variacao], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Excluir', ['delete', 'id' => $model->id_variacao], [
                'class' => 'btn btn-danger',
                'data' => ['confirm' => 'Tem certeza que deseja excluir esta variação?', 'method' => 'post'],
            ]) ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id_variacao',
            [
                'label' => 'Produto',
                'value' => function($model) {
                    return $model->produto ? $model->produto->nome : '(Não definido)';
                },
            ],
            [
                'label' => 'Categoria',
                'value' => function($model) {
                    return $model->produto && $model->produto->categoria ? $model->produto->categoria->nome : '(Não definida)';
                },
            ],
            
            'cor',
            'tamanho',
            'motor',
        ],
    ]) ?>
</div>
