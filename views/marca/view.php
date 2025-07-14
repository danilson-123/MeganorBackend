<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Marca $model */

$this->title = $model->nome;
$this->params['breadcrumbs'][] = ['label' => 'Marcas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="marca-view container">
    <h1 class="mb-4"><?= Html::encode($model->nome) ?></h1>

    <?php if ($model->imagem): ?>
        <img src="<?= Yii::getAlias('@web') . '/' . $model->imagem ?>" style="max-width: 300px; border: 1px solid #ccc; padding: 5px;" loading="lazy">
    <?php endif; ?>

    <p><strong>Total de produtos:</strong> <?= $model->total_produtos ?></p>

    <div class="mt-3 mb-4">
        <?= Html::a('Atualizar', ['update', 'id' => $model->id_marca], ['class' => 'btn btn-primary me-2']) ?>
        <?= Html::a('Remover', ['delete', 'id' => $model->id_marca], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Tem certeza que deseja excluir esta marca?',
                'method' => 'post',
            ],
        ]) ?>
        <?= Html::a('Voltar', ['index'], ['class' => 'btn btn-secondary']) ?>
    </div>

    <h3>Produtos com esta marca</h3>

    <?php if ($model->produtos): ?>
        <div class="row">
            <?php foreach ($model->produtos as $produto): ?>
                <div class="col-md-4 mb-4">
                    <div class="card produto-card h-100 d-flex flex-column justify-content-between">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase fw-bold"><?= Html::encode($produto->nome) ?></h5>
                            <p class="card-text descricao-limitada"><?= Html::encode($produto->descricao) ?></p>
                        </div>
                        <div class="card-footer text-center bg-white border-top-0">
                            <?= Html::a('Ver Produto', ['produto/view', 'id' => $produto->id_produto], ['class' => 'btn btn-outline-danger btn-sm']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Não há produtos associados a esta marca.</p>
    <?php endif; ?>
</div>

<style>
  .produto-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: box-shadow 0.3s ease;
  }

  .produto-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  }

  .produto-card .card-body {
    flex-grow: 1;
  }

  .descricao-limitada {
    display: -webkit-box;
    -webkit-line-clamp: 3; 
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .card-footer {
    background: none;
  }
</style>
