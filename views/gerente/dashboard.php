<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Pedido;
use app\models\Cliente;
use app\models\Produto;
use app\models\Avaliacao;
use app\models\Itempedido;
use app\models\Variacaoproduto;

// Título da página
$this->title = Yii::t('app', 'Painel Gerente');
$this->registerCssFile('@web/css/meganor.css');

// KPIs com cache (5 minutos)
$cache = Yii::$app->cache;
$totalEncomendas = $cache->getOrSet('totalEncomendas', fn() => Pedido::find()->count(), 300);
$encomendasNovas = $cache->getOrSet('encomendasNovas', function() {
    return Pedido::find()
        ->where(['status' => ['pendente', 'confirmado']])
        ->count();
}, 300);
$clientesTotais = $cache->getOrSet('clientesTotais', fn() => Cliente::find()->count(), 300);
$vendasMes = $cache->getOrSet('vendasMes', fn() =>
    Pedido::find()->where(['between', 'data_pedido', date('Y-m-01'), date('Y-m-t')])->sum('total'), 300);

// Evita N+1 queries
$pedidos = Pedido::find()->with('cliente')->orderBy(['data_pedido' => SORT_DESC])->limit(5)->all();
$avaliacoes = Avaliacao::find()->with(['cliente', 'produto'])->orderBy(['data_avaliacao' => SORT_DESC])->limit(5)->all();
$produtosIndisponiveis = Produto::find()->where(['disponivel' => 0])->limit(5)->all();
$clientesRecentes = Cliente::find()->orderBy(['data_registo' => SORT_DESC])->limit(5)->all();

// Produtos mais vendidos
$topProdutos = Itempedido::find()
    ->select(['id_variacao', 'SUM(quantidade) as total_vendido'])
    ->groupBy('id_variacao')
    ->orderBy(['total_vendido' => SORT_DESC])
    ->limit(5)
    ->asArray()
    ->all();

// Gráfico de vendas
$meses = [];
$valores = [];
for ($i = 5; $i >= 0; $i--) {
    $inicio = date('Y-m-01', strtotime("-$i months"));
    $fim = date('Y-m-t', strtotime($inicio));
    $mesNome = date('M/Y', strtotime($inicio));
    $soma = Pedido::find()->where(['between', 'data_pedido', $inicio, $fim])->sum('total') ?? 0;
    $meses[] = $mesNome;
    $valores[] = round((float)$soma, 2);
}
?>

<h1 class="mb-4 text-center"><i class="bi bi-speedometer2" aria-hidden="true"></i> <?= Yii::t('app', 'Painel de Controlo') ?></h1>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['<i class="bi bi-bar-chart-line-fill"></i> Vendas do Mês', '€ ' . number_format($vendasMes, 2, ',', '.'), 'bg-kpi-red'],
        ['<i class="bi bi-people-fill"></i> Clientes Totais', $clientesTotais, 'bg-kpi-black'],
        ['<i class="bi bi-bag-check-fill"></i> Total de Encomendas', $totalEncomendas, 'bg-kpi-grey'],
        ['<i class="bi bi-cart-plus-fill"></i> Encomendas Novas', $encomendasNovas, 'bg-kpi-white']
    ];
    foreach ($cards as [$titulo, $valor, $cor]): ?>
        <div class="col-md-3">
            <div class="card card-kpi <?= $cor ?> h-100 border-0">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h6 class="card-title text-uppercase"><?= $titulo ?></h6>
                    <p class="card-text display-6 fw-bold"><?= $valor ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Gráfico -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold"><i class="bi bi-graph-up-arrow"></i> Vendas dos Últimos 6 Meses</div>
    <div class="card-body">
        <canvas id="graficoVendas" height="100" aria-label="Gráfico de vendas" role="img"></canvas>
    </div>
</div>

<!-- Últimas Encomendas -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold"><i class="bi bi-box"></i> Últimas Encomendas</div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-striped mb-0 table-hover">
            <thead class="table-light sticky-top">
                <tr><th>ID</th><th>Cliente</th><th>Total (€)</th><th>Data</th><th>Status</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?= Html::encode($pedido->id_pedido) ?></td>
                    <td><?= Html::encode($pedido->cliente->nome ?? '-') ?></td>
                    <td><?= number_format($pedido->total, 2, ',', '.') ?></td>
                    <td><?= date('d/m/Y', strtotime($pedido->data_pedido)) ?></td>
                    <td><?= Html::encode(ucfirst($pedido->status)) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Últimas Avaliações -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold"><i class="bi bi-star-fill"></i> Últimas Avaliações</div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Cliente</th><th>Produto</th><th>Nota</th><th>Comentário</th><th>Data</th></tr>
            </thead>
            <tbody>
            <?php foreach ($avaliacoes as $avaliacao): ?>
                <tr>
                    <td><?= Html::encode($avaliacao->cliente->nome ?? '-') ?></td>
                    <td><?= Html::encode($avaliacao->produto->nome ?? '-') ?></td>
                    <td><?= Html::encode($avaliacao->nota) ?></td>
                    <td><?= Html::encode($avaliacao->comentario) ?></td>
                    <td><?= $avaliacao->data_avaliacao !== '1970-01-01' ? date('d/m/Y', strtotime($avaliacao->data_avaliacao)) : '-' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Produtos Indisponíveis -->
<div class="card mb-4 shadow-sm border-danger">
    <div class="card-header bg-danger text-white fw-bold"><i class="bi bi-exclamation-triangle-fill"></i> Produtos Indisponíveis</div>
    <div class="card-body p-0">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>Disponibilidade</th></tr></thead>
            <tbody>
                <?php foreach ($produtosIndisponiveis as $p): ?>
                <tr>
                    <td><?= Html::encode($p->nome) ?></td>
                    <td><?= $p->disponivel ? 'Disponível' : 'Indisponível' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Novos Clientes -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold"><i class="bi bi-person-plus-fill"></i> Novos Clientes</div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>Email</th><th>Data de Registo</th></tr></thead>
            <tbody>
                <?php foreach ($clientesRecentes as $c): ?>
                <tr>
                    <td><?= Html::encode($c->nome) ?></td>
                    <td><?= Html::encode($c->email) ?></td>
                    <td><?= date('d/m/Y', strtotime($c->data_registo)) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Produtos Mais Vendidos -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold"><i class="bi bi-trophy-fill"></i> Top Produtos Mais Vendidos</div>
    <div class="card-body p-0 table-responsive">
        <table class="table table-sm table-striped mb-0">
            <thead class="table-light"><tr><th>Produto</th><th>Total Vendido</th></tr></thead>
            <tbody>
<?php foreach ($topProdutos as $tp): ?>
    <?php
        $variacao = Variacaoproduto::find()->with('produto')->where(['id_variacao' => $tp['id_variacao']])->one();
        $nomeProduto = $variacao && $variacao->produto ? $variacao->produto->nome : 'Desconhecido';
    ?>
    <tr>
        <td><?= Html::encode($nomeProduto) ?></td>
        <td><?= Html::encode($tp['total_vendido']) ?></td>
    </tr>
<?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Botões -->
<div class="card p-4 shadow-sm mb-5 border border-dark">
    <h5 class="mb-3"><i class="bi bi-funnel-fill"></i> Exportar Relatório</h5>

    <form id="export-form" method="get" action="<?= Url::to(['relatorio/exportar-pdf']) ?>" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tipo de Relatório</label>
            <select name="tipo" id="tipo-relatorio" class="form-select" required>
                <option value="">-- Escolha --</option>
                <option value="pedidos">Pedidos</option>
                <option value="produtos">Produtos</option>
            </select>
        </div>

        <!-- Filtros dinâmicos -->
        <div id="filtro-pedidos" class="col-md-4 d-none">
            <label class="form-label">IDs do Pedido (ex: 1,3,8)</label>
            <input type="text" name="id" class="form-control" placeholder="IDs separados por vírgula">
        </div>

        <div id="trimestre-pedidos" class="col-md-4 d-none">
            <label class="form-label">Ou por Trimestre</label>
            <select name="trimestre" class="form-select">
                <option value="">-- Selecione --</option>
                <?php for ($ano = date('Y'); $ano >= 2022; $ano--): ?>
                    <?php for ($t = 1; $t <= 4; $t++): ?>
                        <option value="<?= $ano ?>-T<?= $t ?>"><?= $ano ?> - Trimestre <?= $t ?></option>
                    <?php endfor; ?>
                <?php endfor; ?>
            </select>
        </div>

        <div id="filtro-produtos" class="col-md-4 d-none">
            <label class="form-label">Categoria</label>
            <select name="categoria" class="form-select">
                <option value="">Todos</option>
                <?php foreach (\app\models\Categoria::find()->orderBy('nome')->all() as $cat): ?>
                    <option value="<?= $cat->id_categoria ?>"><?= Html::encode($cat->nome) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="bi bi-file-earmark-pdf-fill"></i> PDF
            </button>
        </div>
    </form>
</div>

<?php
// JS inline
$this->registerJs(<<<JS
    $('#tipo-relatorio').on('change', function() {
        const tipo = $(this).val();
        const form = $('#export-form');

        if (tipo === 'pedidos') {
            $('#filtro-pedidos, #trimestre-pedidos').removeClass('d-none');
            $('#filtro-produtos').addClass('d-none');
            form.attr('action', '/relatorio/exportar-pdf');
        } else if (tipo === 'produtos') {
            $('#filtro-pedidos, #trimestre-pedidos').addClass('d-none');
            $('#filtro-produtos').removeClass('d-none');
            form.attr('action', '/relatorio/exportar-produtos-pdf');
        } else {
            $('.d-none').addClass('d-none');
            form.attr('action', '#');
        }
    });
JS);
?>


<!-- Gráfico (defer) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById('graficoVendas').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($meses) ?>,
            datasets: [{
                label: 'Vendas (€)',
                data: <?= json_encode($valores) ?>,
                fill: true,
                backgroundColor: 'rgba(75,192,192,0.2)',
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>