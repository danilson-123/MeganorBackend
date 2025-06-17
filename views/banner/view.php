<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->titulo;
?>
<div class="banner-view container mt-4">
    <div class="card shadow p-4">
        <h2 class="mb-4"><?= Html::encode($model->titulo) ?></h2>

        <?php if ($model->imagem): ?>
            <div class="mb-4 text-center">
                <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" class="img-fluid" style="max-height: 300px;">
            </div>
        <?php endif; ?>

        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id',
                'titulo',
                'descricao:ntext',
                'link_destino:url',
                'ordem',
                [
                    'attribute' => 'ativo',
                    'value' => $model->ativo ? 'Sim' : 'Não',
                ],
                'criado_em:datetime',
                'atualizado_em:datetime',
            ],
        ]) ?>

       <div class="mt-4 text-center">
    <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary mx-2']) ?>
    <?= Html::a('Excluir', ['delete', 'id' => $model->id], [
        'class' => 'btn btn-danger mx-2',
        'data' => ['confirm' => 'Deseja realmente excluir este banner?', 'method' => 'post'],
    ]) ?>
    <?= Html::a('Voltar', ['index'], ['class' => 'btn btn-secondary mx-2']) ?>
</div>

    </div>
</div>
