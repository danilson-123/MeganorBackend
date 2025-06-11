<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

$this->title = 'Gerir Promoções';
$this->params['breadcrumbs'][] = ['label' => 'Categorias', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $categoria->nome, 'url' => ['view', 'id' => $categoria->id_categoria]];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container mt-4">
    <div class="card p-4 shadow rounded">
        <h2 class="mb-4 text-danger">🛒 Gerir Promoções</h2>
        <p class="text-muted">Selecione os produtos em promoção e defina o percentual de desconto.</p>

        <?php $form = ActiveForm::begin(); ?>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Produto</th>
                        <th>Categoria</th>
                        <th>Preço Original (€)</th>
                        <th>Em Promoção</th>
                        <th>% Desconto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $produto): ?>
                        <tr>
                            <td><?= $produto->id_produto ?></td>
                            <td><?= Html::encode($produto->nome) ?></td>
                            <td><?= Html::encode($produto->categoria->nome ?? '-') ?></td>
                            <td><?= number_format($produto->preco, 2, ',', '.') ?></td>
                            <td class="text-center">
                                <input type="checkbox"
                                    name="promocoes[<?= $produto->id_produto ?>][em_promocao]"
                                    class="form-check-input toggle-promo"
                                    data-id="<?= $produto->id_produto ?>"
                                    <?= $produto->em_promocao ? 'checked' : '' ?>>
                            </td>
                            <td>
                                <input type="number"
                                    name="promocoes[<?= $produto->id_produto ?>][percentual_desconto]"
                                    class="form-control desconto-input"
                                    min="1" max="100" step="0.1"
                                    placeholder="%" 
                                    value="<?= $produto->percentual_desconto ?>"
                                    <?= $produto->em_promocao ? '' : 'disabled' ?>>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-end">
            <?= Html::submitButton('💾 Salvar Promoções em Lote', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Voltar', ['view', 'id' => $categoria->id_categoria], ['class' => 'btn btn-secondary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php
$js = <<<JS
// Habilita ou desabilita input de desconto com base no checkbox
document.querySelectorAll('.toggle-promo').forEach(function(checkbox) {
    checkbox.addEventListener('change', function() {
        var id = this.dataset.id;
        var input = document.querySelector('input[name="promocoes[' + id + '][percentual_desconto]"]');
        input.disabled = !this.checked;
        if (!this.checked) {
            input.value = '';
        }
    });
});
JS;
$this->registerJs($js);
?>

<style>
    .table th, .table td {
        vertical-align: middle;
        text-align: center;
    }
    .table td:nth-child(2), .table td:nth-child(3) {
        text-align: left;
    }
</style>
