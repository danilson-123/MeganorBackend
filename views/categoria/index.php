<?php 

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\search\CategoriaSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Categorias';
$this->params['breadcrumbs'][] = $this->title;

$perfil = Yii::$app->user->identity->perfil ?? null;

// Botão "Criar Categoria" no cabeçalho
if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Categoria', ['criar'], ['class' => 'btn-criar']);
}

// Bloqueio de acesso não autorizado
if (!in_array($perfil, ['secretario', 'gerente'])) {
    echo "<div class='alert alert-danger'>Acesso negado.</div>";
    return;
}
?>

<div class="categoria-index container">
    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>

    <!-- Filtros -->
    <div id="filtros-container" class="card card-body mb-4 shadow-sm border rounded">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
            'options' => ['data-pjax' => true],
        ]); ?>

        <div class="row">
            <div class="col-md-4">
                <?= $form->field($searchModel, 'filtroAvancado')->dropDownList([
                    'maisProcuradas' => 'Mais Procuradas',
                    'comProdutos' => 'Com Produtos',
                    'semProdutos' => 'Sem Produtos',
                ], ['prompt' => 'Todas as Categorias'])->label('Filtro Geral') ?>
            </div>
        </div>

        <div class="form-group mt-3">
            <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary ms-2']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <!-- Cards -->
    <?php Pjax::begin(['id' => 'pjax-categoria-grid', 'enablePushState' => false]); ?>
    <div class="row">
        <?php foreach ($dataProvider->getModels() as $categoria): ?>
            <div class="col-sm-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">

                    <div class="card-body d-flex flex-column">
                        <small class="text-muted mb-2">ID: <?= $categoria->id_categoria ?></small>

                        <h5 class="card-title text-uppercase fw-bold">
                            <?= Html::encode($categoria->nome) ?>
                        </h5>

                        <p class="card-text text-muted small descricao-limitada">
                            <?= Html::encode($categoria->descricao) ?>
                        </p>

                        <p class="card-text mt-auto">
                            <strong>Visualizações:</strong> <?= (int) $categoria->views ?>
                        </p>
                    </div>

                    <!-- Somente botão "Ver" -->
                    <div class="card-footer bg-white text-center">
                        <?= Html::a('Ver', ['view', 'id' => $categoria->id_categoria], ['class' => 'btn-ver']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php Pjax::end(); ?>
    <div class="d-flex justify-content-center mt-4">
    <?= \yii\widgets\LinkPager::widget([
        'pagination' => $dataProvider->pagination,
        'options' => ['class' => 'pagination'],
        'linkOptions' => ['class' => 'page-link'],
        'disabledPageCssClass' => 'disabled',
        'activePageCssClass' => 'active',
        'prevPageLabel' => '«',
        'nextPageLabel' => '»',
    ]) ?>
</div>

</div>

<!-- ESTILOS -->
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

.btn-criar {
    background-color: #dc3545;
    color: #fff;
    font-weight: bold;
    border-radius: 8px;
    padding: 8px 20px;
    text-transform: uppercase;
    border: none;
    transition: background-color 0.3s ease;
}

.btn-criar:hover {
    background-color: #bb2d3b;
}

#filtros-container.card {
    border: 2px solid #000;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    border-radius: 10px;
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

.card-footer .btn-ver {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 6px 20px;
    font-weight: bold;
    border-radius: 6px;
    text-transform: uppercase;
}
</style>
