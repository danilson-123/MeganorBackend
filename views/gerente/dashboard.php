<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Pedido;
use app\models\Cliente;
use app\models\Produto;
use app\models\Avaliacao;
use app\models\Itempedido;

// KPIs
$totalEncomendas = Pedido::find()->count();
$encomendasNovas = Pedido::find()->where(['status' => 'novo'])->count();
$clientesTotais = Cliente::find()->count();
$vendasMes = Pedido::find()
    ->where(['between', 'data_pedido', date('Y-m-01'), date('Y-m-t')])
    ->sum('total');

// Produtos com estoque crítico
$produtosCriticos = Produto::find()->where(['<', 'stock', 5])->limit(5)->all();

// Clientes recentes
$clientesRecentes = Cliente::find()->orderBy(['data_registo' => SORT_DESC])->limit(5)->all();

// Produtos mais vendidos
$topProdutos = Itempedido::find()
    ->select(['id_variacao', 'SUM(quantidade) as total_vendido'])
    ->groupBy('id_variacao')
    ->orderBy(['total_vendido' => SORT_DESC])
    ->limit(5)
    ->asArray()
    ->all();

// Gráfico de vendas por mês
$meses = [];
$valores = [];
for ($i = 5; $i >= 0; $i--) {
    $inicio = date('Y-m-01', strtotime("-$i months"));
    $fim = date('Y-m-t', strtotime($inicio));
    $mesNome = date('M/Y', strtotime($inicio));
    $soma = Pedido::find()
        ->andWhere(['between', 'data_pedido', $inicio, $fim])
        ->sum('total') ?? 0;
    $meses[] = $mesNome;
    $valores[] = round($soma, 2);
}

$this->title = 'Painel Gerente';
?>

<h1 class="mb-4 text-center">📊 Painel de Controlo</h1>

<!-- KPIs -->
<div class="row g-3 mb-4">
    <?php
   $cards = [
    ['📈 Vendas do Mês', '€ ' . number_format($vendasMes, 2, ',', '.'), 'bg-kpi-red'],
    ['👥 Clientes Totais', $clientesTotais, 'bg-kpi-black'],
    ['🛒 Total de Encomendas', $totalEncomendas, 'bg-kpi-grey'],
    ['🆕 Encomendas Novas', $encomendasNovas, 'bg-kpi-white']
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

<!-- Gráfico de Vendas -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold">📊 Vendas dos Últimos 6 Meses</div>
    <div class="card-body">
        <canvas id="graficoVendas" height="100"></canvas>
    </div>
</div>

<!-- Últimas Encomendas -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold">📦 Últimas Encomendas</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0 table-hover">
            <thead class="table-light sticky-top">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Total (€)</th>
                    <th>Data</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (Pedido::find()->orderBy(['data_pedido' => SORT_DESC])->limit(5)->all() as $pedido): ?>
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
    <div class="card-header bg-light fw-bold">⭐ Últimas Avaliações</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Cliente</th>
                    <th>Produto</th>
                    <th>Nota</th>
                    <th>Comentário</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (Avaliacao::find()->orderBy(['data_avaliacao' => SORT_DESC])->limit(5)->all() as $avaliacao): ?>
                <tr>
                    <td><?= Html::encode($avaliacao->cliente->nome ?? '-') ?></td>
                    <td><?= Html::encode($avaliacao->produto->nome ?? '-') ?></td>
                    <td><?= Html::encode($avaliacao->nota) ?></td>
                    <td><?= Html::encode($avaliacao->comentario) ?></td>
                    <td>
                        <?= $avaliacao->data_avaliacao != '1970-01-01' ? date('d/m/Y', strtotime($avaliacao->data_avaliacao)) : '-' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Produtos com Estoque Crítico -->
<div class="card mb-4 shadow-sm border-danger">
    <div class="card-header bg-danger text-white fw-bold">⚠️ Produtos com Estoque Crítico</div>
    <div class="card-body p-0">
        <table class="table table-bordered table-sm mb-0">
            <thead class="table-light"><tr><th>Nome</th><th>Stock</th></tr></thead>
            <tbody>
                <?php foreach ($produtosCriticos as $p): ?>
                <tr>
                    <td><?= Html::encode($p->nome) ?></td>
                    <td><?= Html::encode($p->stock) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Novos Clientes -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold">🆕 Novos Clientes</div>
    <div class="card-body p-0">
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

<!-- Top Produtos Mais Vendidos -->
<div class="card mb-4 shadow-sm">
    <div class="card-header bg-light fw-bold">🏆 Top Produtos Mais Vendidos</div>
    <div class="card-body p-0">
        <table class="table table-sm table-striped mb-0">
            <thead class="table-light"><tr><th>Produto</th><th>Total Vendido</th></tr></thead>
            <tbody>
            <?php foreach ($topProdutos as $tp): ?>
                <?php
                    $item = \app\models\Itempedido::find()->where(['id_variacao' => $tp['id_variacao']])->one();
                    $nomeProduto = $item->produto->nome ?? 'Desconhecido';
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

<!-- Botões de Exportação -->
<div class="mb-5 d-flex gap-2">
    <a href="<?= Url::to(['relatorio/exportar-pdf']) ?>" class="btn btn-outline-primary">📄 Exportar PDF</a>
    <a href="<?= Url::to(['relatorio/exportar-excel']) ?>" class="btn btn-outline-success">📊 Exportar Excel</a>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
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
</script>

<style>
/* Estilo personalizado para os KPIs */

.bg-kpi-red {
    background-color: #D8000C !important; /* vermelho forte do logo */
    color: white;
}

.bg-kpi-black {
    background-color: #000000 !important; /* preto */
    color: white;
}

.bg-kpi-grey {
    background-color: #444 !important; /* cinza escuro */
    color: white;
}

.bg-kpi-white {
    background-color: #ffffff !important;
    color: #D8000C;
    border: 1px solid #D8000C;
}

.card-kpi {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    border-radius: 12px;
}

.card-kpi:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
}
</style>
