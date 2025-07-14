<?php
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\Pedido;
use app\models\Cliente;
use app\models\Notificacao;
use app\models\Mensagem;

app\assets\AppAsset::register($this);

$funcionarioLogado = Yii::$app->user->identity;
$clientesPendentes = 0;
$notifPendentes = 0;
$mensagensPendentes = 0;
$avaliacoesPendentes = 0;

$funcId = is_numeric($funcionarioLogado->id) ? $funcionarioLogado->id : explode('_', $funcionarioLogado->id)[1] ?? null;

if (in_array($funcionarioLogado->perfil, ['gerente', 'secretario'])) {
    $clientesPendentes = Cliente::getNaoVisualizadosPorFuncionario($funcionarioLogado->id);

    if ($funcId) {
        $notifPendentes = Notificacao::getNaoVisualizadasPorFuncionario($funcId);
        $mensagensPendentes = Mensagem::getNaoVisualizadasPorFuncionario($funcId);
        $avaliacoesPendentes = \app\models\Avaliacao::getNaoVisualizadasPorFuncionario($funcId);
        $clientesProfissionaisPendentes = \app\models\Cliente::find()
    ->where(['perfil' => 'cliente', 'solicita_perfil_profissional' => true])
    ->count();
    }
}

?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f9;
    }

    .navbar {
        height: 50px;
        background-color: #1f1f1f;
        color: white;
        display: flex;
        align-items: center;
        padding: 0 20px;
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
    }

    .sidebar {
        position: fixed;
        top: 50px;
        left: 0;
        width: 230px;
        height: calc(100vh - 50px);
        background-color: #343a40;
        color: white;
        overflow-y: auto;
        padding-bottom: 30px;
        transition: transform 0.3s ease;
    }

    .sidebar a {
        color: #c2c7d0;
        padding: 10px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .sidebar a:hover {
        background-color: #495057 !important;
        color: #fff;
    }

    .sidebar strong {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 25px;
        color: #ffffff;
        font-size: 14px;
        margin-top: 15px;
    }

    .sidebar strong i {
        font-size: 16px;
    }

    .content {
        margin-left: 230px;
        padding: 80px 30px 30px 30px;
    }

    .menu-toggle {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        margin-right: 15px;
        cursor: pointer;
        display: none;
    }

    .badge-custom {
        font-size: 0.75rem;
        padding: 4px 8px;
        border-radius: 50%;
        background-color: #dc3545;
        border: 2px solid #fff;
        color: white;
        margin-left: auto;
        animation: badgePulse 5s infinite ease-in-out;
    }

    @keyframes badgePulse {
        0% {
            transform: rotateY(0deg);
            border-color: #fff;
        }
        50% {
            transform: rotateY(12deg);
            border-color: #000;
        }
        100% {
            transform: rotateY(0deg);
            border-color: #fff;
        }
    }

    .menu-com-badge:hover {
        background-color: #495057 !important;
        color: #fff;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-230px);
            z-index: 999;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .menu-toggle {
            display: block;
        }

        .content {
            padding: 80px 15px 30px 15px;
        }
    }
</style>

</head>
<body>
<?php $this->beginBody() ?>

<div class="navbar">
    <button class="menu-toggle" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
    <?= Html::a('MEGANOR', ['/gerente/dashboard'], ['class' => 'meganor-opcao-3']) ?>
</div>

<div class="wrapper">
    <nav class="sidebar" aria-label="Menu principal">
        <ul class="list-unstyled mb-0">
            <li><strong><i class="bi bi-box-seam"></i> Produtos</strong></li>
            <li><a href="/produto">Produtos</a></li>
            <li><a href="/variacaoproduto">Variações</a></li>
            <li><a href="/categoria/index">Categorias</a></li>
            <li><a href="<?= Url::to(['/marca/index']) ?>">Marcas</a></li>

            <li><strong><i class="bi bi-cart-check"></i> Encomendas</strong></li>
            <?php $pendentes = Pedido::getTotalPendentes(); ?>
            <li>
                <a href="<?= Url::to(['/pedido/index']) ?>" class="<?= $pendentes > 0 ? 'menu-com-badge' : '' ?>">
                    Pedidos
                    <?php if ($pendentes > 0): ?>
                        <span class="badge-custom"><?= $pendentes ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li><strong><i class="bi bi-person"></i> Clientes</strong></li>
            <li>
                <a href="<?= Url::to(['/cliente/index']) ?>" class="<?= $clientesPendentes > 0 ? 'menu-com-badge' : '' ?>">
                    Clientes
                    <?php if ($clientesPendentes > 0): ?>
                        <span class="badge-custom"><?= $clientesPendentes ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li>
    <a href="<?= Url::to(['/cliente/pendentes-profissionais']) ?>" class="<?= $clientesProfissionaisPendentes > 0 ? 'menu-com-badge' : '' ?>">
        Solicitações Profissionais
        <?php if ($clientesProfissionaisPendentes > 0): ?>
            <span class="badge-custom"><?= $clientesProfissionaisPendentes ?></span>
        <?php endif; ?>
    </a>
</li>

<li>
    <a href="<?= Url::to(['/cliente/profissionais']) ?>">
        Clientes Profissionais
    </a>
</li>


            <li><strong><i class="bi bi-gear"></i> Sistema</strong></li>
            <li><a href="/funcionario/index">Funcionários</a></li>
            <li><a href="/permissao/index">Permissões</a></li>
            <li><a href="/logalteracoes">Logs</a></li>

            <?php if (in_array($funcionarioLogado->perfil, ['gerente', 'secretario'])): ?>
    <li><strong><i class="bi bi-image"></i> Banners</strong></li>
    <li><a href="<?= Url::to(['/banner/index']) ?>">Gerenciar Banners</a></li>
<?php endif; ?>

            <li><strong><i class="bi bi-truck"></i> Logística</strong></li>
            <li><a href="/instalacao/index">Instalações</a></li>
            <li><a href="/metodoenvio/index">Método de Envio</a></li>
            <li><a href="/metodopagamento/index">Método de Pagamento</a></li>

            <li><strong><i class="bi bi-chat-dots"></i> Comunicação</strong></li>
            <li>
                <a href="<?= Url::to(['/notificacao/index']) ?>" class="<?= $notifPendentes > 0 ? 'menu-com-badge' : '' ?>">
                    Notificações
                    <?php if ($notifPendentes > 0): ?>
                        <span class="badge-custom"><?= $notifPendentes ?></span>
                    <?php endif; ?>
                </a>
            </li>
           <li>
    <a href="<?= Url::to(['/mensagem/index']) ?>" class="<?= $mensagensPendentes > 0 ? 'menu-com-badge' : '' ?>">
        Mensagens
        <?php if ($mensagensPendentes > 0): ?>
            <span class="badge-custom"><?= $mensagensPendentes ?></span>
        <?php endif; ?>
    </a>
</li>


            <li><strong><i class="bi bi-star"></i> Avaliações</strong></li>
           <li>
    <a href="<?= Url::to(['/avaliacao/index']) ?>" class="<?= $avaliacoesPendentes > 0 ? 'menu-com-badge' : '' ?>">
        Avaliações
        <?php if ($avaliacoesPendentes > 0): ?>
            <span class="badge-custom"><?= $avaliacoesPendentes ?></span>
        <?php endif; ?>
    </a>
</li>


            <li><strong><i class="bi bi-box-arrow-right"></i> Sessão</strong></li>
            <li>
                <a href="/site/logout" data-method="post">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout (<?= Html::encode($funcionarioLogado->nome) ?>)
                </a>
            </li>
        </ul>
    </nav>

    <div class="content">
        <?= $content ?>
    </div>
</div>

<?php $this->endBody() ?>
<script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('active');
    }

    document.addEventListener('click', function (event) {
        const sidebar = document.querySelector('.sidebar');
        const toggleBtn = document.querySelector('.menu-toggle');
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnButton = toggleBtn.contains(event.target);
        const isMobile = window.innerWidth <= 768;

        if (!isClickInsideSidebar && !isClickOnButton && sidebar.classList.contains('active') && isMobile) {
            sidebar.classList.remove('active');
        }
    });
</script>
<?php $this->endPage() ?>
</body>
</html>
