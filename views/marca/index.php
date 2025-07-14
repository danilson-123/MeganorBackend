<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Marcas';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;
?>
<?php
if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Marca', ['create'], ['class' => 'btn-criar']);
}
?>

<div class="marca-index container">
    <h1 class="text-center mb-4"><?= Html::encode($this->title) ?></h1>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $marca): ?>
            <div class="col-sm-12 col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                    <?php if ($marca->imagem): ?>
                        <img src="<?= Url::to('@web/' . $marca->imagem) ?>" class="card-img-top" alt="<?= Html::encode($marca->nome) ?>" loading="lazy">
                    <?php else: ?>
                        <img src="<?= Url::to('@web/images/sem-imagem.webp') ?>" class="card-img-top" alt="Sem imagem" loading="lazy">
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title text-uppercase fw-bold"><?= Html::encode($marca->nome) ?></h5>
                        <p class="card-text"><strong>Produtos:</strong> <?= $marca->total_produtos ?></p>
                    </div>

                    <div class="card-footer text-center">
                        <?= Html::a('Ver', ['view', 'id' => $marca->id_marca], ['class' => 'btn-ver']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
