<?php

use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use yii\widgets\ActiveForm;
use app\models\Categoria;
use yii\helpers\Url;
use yii\widgets\Pjax;

$perfil = Yii::$app->user->identity->perfil ?? null;

$this->title = 'Produtos';
if ($perfil !== 'gerente') {
    $this->params['breadcrumbs'][] = $this->title;
}

?>
<?php
// Botões personalizados do header para gerente e secretario
if (in_array($perfil, ['gerente', 'secretario'])) {
    $this->blocks['headerButtons'] = Html::a('Criar Produto', ['produto/create'], ['class' => 'btn-criar']);
}
?>
<div class="produto-index container">

    <!-- Título centralizado -->
    <h1 class="mb-4 text-center"><?= Html::encode($this->title) ?></h1>


    <!-- Botão hambúrguer (visível em telas pequenas) -->
    <button class="btn btn-outline-dark mb-3 d-md-none" type="button" id="toggle-filtros">
        <i class="bi bi-list"></i> Filtros
    </button>

    <!-- Filtros (visíveis por padrão em telas médias+) -->
    <div id="filtros-container" class="card card-body mb-3 d-none d-md-block">
        <?php $form = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
        ]); ?>

        <?php if (in_array($perfil, ['cliente', 'cliente_profissional'])): ?>
            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'preco_min')->input('number', ['step' => '0.01'])->label('Preço mínimo') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'preco_max')->input('number', ['step' => '0.01'])->label('Preço máximo') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'disponivel')->dropDownList([
                        '' => 'Todos',
                        1 => 'Apenas disponíveis',
                        0 => 'Apenas esgotados',
                    ])->label('Disponibilidade') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'id_categoria')->dropDownList(
                        ArrayHelper::map(Categoria::find()->all(), 'id_categoria', 'nome'),
                        ['prompt' => 'Todas']
                    )->label('Categoria') ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'marca')->textInput()->label('Marca') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($searchModel, 'tag')->textInput()->label('Tag (Descrição)') ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($searchModel, 'filtro_geral')->dropDownList([
                        '' => 'Todos os produtos',
                        'ultimos_7' => 'Criados nos últimos 7 dias',
                        'ultimos_30' => 'Criados nos últimos 30 dias',
                        'atualizados_10' => 'Atualizados nos últimos 10 dias',
                        'disponiveis' => 'Apenas disponíveis',
                        'indisponiveis' => 'Apenas indisponíveis',
                        'promocoes' => 'Categoria: Promoções',
                        'mais_caros' => 'Mais caros primeiro',
                        'mais_baratos' => 'Mais baratos primeiro',
                    ], ['prompt' => 'Escolha'])->label('Filtro Geral') ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="form-group mt-2">
           <?= Html::submitButton('Aplicar Filtros', ['class' => 'btn-criar']) ?>
            <?= Html::a('Resetar', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>

    <?php Pjax::begin(['id' => 'pjax-produto-grid', 'enablePushState' => false]); ?>

    <div class="row">
        <?php foreach ($dataProvider->getModels() as $produto): ?>
            <div class="col-sm-12 col-md-6 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-shadow transition">

                    <?php if ($produto->disponivel == 0): ?>
                        <span class="badge badge-danger position-absolute m-2" style="top: 0; right: 0; background-color: #dc3545;">
                            INDISPONIVEL
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($produto->imagem)): ?>
                     <img src="<?= Url::to('@web/' . $produto->imagem, true) ?>" class="card-img-top" alt="<?= Html::encode($produto->nome) ?>" loading="lazy">
                    <?php else: ?>
                       <img src="<?= Url::to('@web/images/sem-imagem.webp', true) ?>" class="card-img-top" alt="Sem imagem" loading="lazy">
                    <?php endif; ?>

                    <?php if ($produto->em_promocao): ?>
                  <span class="badge badge-success position-absolute m-2" style="top: 0; left: 0; background-color: #28a745;">
                 PROMOÇÃO
                  </span>
                 <?php endif; ?>


                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-tag-fill me-2 text-secondary"></i>
                            <small class="text-muted">
                                <?= Html::encode($produto->marca ?: $produto->categoria->nome ?? 'Sem categoria') ?>
                            </small>
                        </div>

                        <h5 class="card-title text-uppercase fw-bold"><?= Html::encode($produto->nome) ?></h5>

                        <p class="card-text text-muted small descricao-limitada">
                            <?= Html::encode($produto->descricao) ?>
                        </p>

                       <?php if ($produto->em_promocao && $produto->preco_promocional): ?>
    <p class="card-text mt-auto">
        <span class="text-muted text-decoration-line-through">
            €<?= number_format($produto->preco * 1.23, 2, ',', '.') ?>
        </span><br>
        <span class="text-danger fw-bold">
            PROMO: €<?= number_format($produto->precoComIva, 2, ',', '.') ?>
        </span>
    </p>
<?php else: ?>
    <p class="card-text mt-auto">
        <strong>Preço (com IVA):</strong> €<?= number_format($produto->precoComIva, 2, ',', '.') ?>
    </p>
<?php endif; ?>


                      <p class="card-text"><strong>Categoria:</strong> <?= Html::encode($produto->categoria->nome ?? 'Sem categoria') ?></p>
                    </div>

                    <div class="card-footer bg-white text-center">
                       <?= Html::a('Ver', ['produto/' . $produto->id_produto], ['class' => 'btn-ver']) ?>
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

.badge-danger {
    font-size: 0.75rem;
    padding: 0.4em 0.6em;
    border-radius: 0.5rem;
    color: #fff;
}
/* Deixa o select com borda e foco vermelho */
select.form-control,
select {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 6px 10px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

/* Foco vermelho */
select:focus {
    border-color: #dc3545;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

/* Hover vermelho */
select:hover {
    border-color: #dc3545;
}

/* Bordas vermelhas e sombra no card de filtros */
#filtros-container.card {
    border: 2px solid #000 ;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}

/* Só para garantir visual consistente nos botões internos */
.btn-criar {
    font-weight: bold;
}

</style>

<!-- Script para toggle do menu de filtros -->
<?php
$script = <<<JS
document.getElementById('toggle-filtros')?.addEventListener('click', function () {
    const filtros = document.getElementById('filtros-container');
    filtros.classList.toggle('d-none');
});
JS;

$this->registerJs($script);
?>
