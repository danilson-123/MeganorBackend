<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\widgets\Pjax;
use app\models\Categoria;

$this->title = 'Variações de Produto';
$perfil = Yii::$app->user->identity->perfil ?? null;

if ($perfil !== 'gerente') {
    $this->params['breadcrumbs'][] = $this->title;
}

if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Variação', ['variacaoproduto/criar'], ['class' => 'btn-criar']);
}
?>

<div class="variacaoproduto-index container-fluid px-3 px-md-5">

    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>

    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>

    <div id="filtros-container" class="card card-body mb-3 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <div class="row">
    <div class="col-12 col-md-3">
                <?= $form->field($searchModel, 'nome_produto')->textInput()->label('Produto') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($searchModel, 'marca_produto')->textInput()->label('Marca') ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($searchModel, 'categoria_nome')->dropDownList(
                    ArrayHelper::map(Categoria::find()->all(), 'nome', 'nome'),
                    ['prompt' => 'Todas']
                )->label('Categoria') ?>
            </div>
        </div>

        <div class="form-group mt-2">
            <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-variacao-grid', 'enablePushState' => false]); ?>

    <?php
    // Agrupar por produto
   use yii\data\ArrayDataProvider;

$variacoesAgrupadas = [];
foreach ($dataProvider->getModels() as $variacao) {
    if (!$variacao->produto) continue;

    $idProduto = $variacao->produto->id_produto;
    if (!isset($variacoesAgrupadas[$idProduto])) {
        $variacoesAgrupadas[$idProduto] = [
            'produto' => $variacao->produto,
            'cores' => [],
            'id_variacao' => $variacao->id_variacao,
        ];
    }
    $variacoesAgrupadas[$idProduto]['cores'][] = $variacao->cor;
}

// PAGINAR os produtos agrupados (correção real aqui)
$agrupadoProvider = new ArrayDataProvider([
    'allModels' => array_values($variacoesAgrupadas),
    'pagination' => [
        'pageSize' => 12,
    ],
]);

    ?>

    <div class="row">
       <?php foreach ($agrupadoProvider->getModels() as $dados): ?>
            <?php
            $produto = $dados['produto'];
            $cores = implode(', ', array_unique($dados['cores']));
            ?>
      <div class="col-12 col-sm-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">

                    <img src="<?= Url::to('@web/' . (!empty($produto->imagem) ? $produto->imagem : 'images/sem-imagem.webp'), true) ?>" class="card-img-top" alt="Imagem do produto" loading="lazy">

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-tag-fill me-2 text-secondary"></i>
                            <small class="text-muted">
                                <?= Html::encode($produto->marca ?? '-') ?>
                            </small>
                        </div>

                        <h5 class="card-title text-uppercase fw-bold"><?= Html::encode($produto->nome) ?></h5>

                        <p class="card-text text-muted small descricao-limitada">
                            <strong>Cores:</strong> <?= Html::encode($cores) ?><br>
                        </p>

                        <p class="card-text"><strong>Categoria:</strong> <?= Html::encode($produto->categoria->nome ?? 'Sem categoria') ?></p>
                    </div>

                    <div class="card-footer bg-white text-center">
                        <?= Html::a('Ver', ['variacaoproduto/' . $dados['id_variacao']], ['class' => 'btn-ver']) ?>
                        <?php if (in_array($perfil, ['gerente', 'secretario'])): ?>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php Pjax::end(); ?>

    <div class="d-flex justify-content-center mt-4">
    <?= \yii\widgets\LinkPager::widget([
    'pagination' => $agrupadoProvider->pagination,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledPageCssClass' => 'disabled',
        'activePageCssClass' => 'active',
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ]) ?>
</div>


</div>

<style>

    .pagination {
    justify-content: center;
    gap: 0.5rem;
}

.page-link {
    color: #dc3545;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 6px 12px;
    font-weight: bold;
}

.page-item.active .page-link {
    background-color: #dc3545;
    border-color: #dc3545;
    color: white;
}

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
     border-bottom: 1px solid #eee;
    padding-bottom: 4px;
    margin-bottom: 6px;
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
    color: #fff;
    background-color: #dc3545;
    border: 2px solid #000;
    font-weight: bold;
    padding: 6px 14px;
    width: 100%;
}

.btn-ver:hover {
    background-color: #c82333;
    color: #fff;
    text-decoration: none;
}  

/* Estilo para inputs de texto, número e selects */
#filtros-container input[type="text"],
#filtros-container input[type="number"],
#filtros-container select {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 6px 10px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Hover: borda vermelha */
#filtros-container input[type="text"]:hover,
#filtros-container input[type="number"]:hover,
#filtros-container select:hover {
    border-color: #dc3545;
}

/* Foco: borda vermelha com sombra */
#filtros-container input[type="text"]:focus,
#filtros-container input[type="number"]:focus,
#filtros-container select:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    outline: none;
}

@media (max-width: 575.98px) {
    .card {
        margin-left: auto;
        margin-right: auto;
    }
}

</style>

<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;

$this->registerJs($script);
?>
