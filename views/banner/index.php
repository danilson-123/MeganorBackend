<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\Pjax;

$this->title = 'Banners';
$perfil = Yii::$app->user->identity->perfil ?? null;

if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Banner', ['create'], ['class' => 'btn-criar']);
}
?>
<div class="produto-index container">

    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>

    <?php Pjax::begin(['id' => 'pjax-banner-grid', 'enablePushState' => false]); ?>

    <?php if (empty($dataProvider->models)): ?>
        <div class="alert alert-info text-center w-100 mt-4">
            Nenhum banner criado ainda. Clique em <strong>Criar Banner</strong> para adicionar o primeiro.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($dataProvider->getModels() as $banner): ?>
                <div class="col-sm-12 col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 hover-shadow transition">

                        <?php if (!empty($banner->imagem)): ?>
                            <img src="<?= Url::to('@web/' . $banner->imagem, true) ?>" class="card-img-top" alt="<?= Html::encode($banner->titulo) ?>" loading="lazy">
                        <?php else: ?>
                            <img src="<?= Url::to('@web/images/sem-imagem.webp', true) ?>" class="card-img-top" alt="Sem imagem" loading="lazy">
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-uppercase fw-bold"><?= Html::encode($banner->titulo) ?></h5>
                            <p class="card-text text-muted small descricao-limitada"><?= Html::encode($banner->descricao) ?></p>
                            <p class="card-text"><strong>Ordem:</strong> <?= $banner->ordem ?></p>
                            <p class="card-text"><strong>Status:</strong> <?= $banner->ativo ? 'Ativo' : 'Inativo' ?></p>
                        </div>

                        <div class="card-footer bg-white text-center">
                           <?= Html::a('Ver', ['banner/view', 'id' => $banner->id], ['class' => 'btn-ver']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php Pjax::end(); ?>
</div>

<style>
.card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    border-radius: 10px;
    overflow: hidden;
    position: relative;
    border: 2px solid #000 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25) !important;
}

.card-img-top {
    height: 200px;
    width: 100%;
    object-fit: cover;
    border-bottom: 1px solid #eee;
}

.card-title {
    color: #dc3545;
    font-weight: bold;
    text-transform: uppercase;
    min-height: 2.4rem;
    display: flex;
    align-items: center;
}

.card-body {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.card-text.small.descricao-limitada {
    max-height: 3.2em;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.card-footer {
    text-align: center;
    background-color: #fff;
    border-top: 1px solid #eee;
}

.card-footer .btn {
    margin: 0 auto;
}

.btn-ver {
    background-color: #dc3545;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 4px;
    padding: 6px 12px;
    transition: background-color 0.3s ease;
}

.btn-ver:hover {
    background-color: #bb2d3b;
    color: white;
}

</style>
