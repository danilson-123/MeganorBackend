<?php
use yii\helpers\Html;

app\assets\AppAsset::register($this);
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

    <!-- Bootstrap Icons CDN -->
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

    .navbar h4 {
        margin: 0;
        color: #ff2d2d;
        font-weight: bold;
        letter-spacing: 1px;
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
        display: block;
        text-decoration: none;
    }

    .sidebar a:hover {
        background-color: #495057;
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
    <h4>MEGANOR</h4>
</div>

<div class="wrapper">
  <nav class="sidebar" aria-label="Menu principal">
    <ul class="list-unstyled mb-0">
        <li><strong><i class="bi bi-box-seam" aria-hidden="true"></i> Produtos</strong></li>
        <li><a href="/produto/index">Produtos</a></li>
        <li><a href="/variacao/index">Variações</a></li>
        <li><a href="/categoria/index">Categorias</a></li>

        <li><strong><i class="bi bi-cart-check" aria-hidden="true"></i> Encomendas</strong></li>
        <li><a href="/pedido/index">Pedidos</a></li>
        <li><a href="/item-pedido/index">Itens do Pedido</a></li>
        <li><a href="/carrinho/index">Carrinho</a></li>

        <li><strong><i class="bi bi-person" aria-hidden="true"></i> Clientes</strong></li>
        <li><a href="/cliente/index">Clientes</a></li>
        <li><a href="/endereco/index">Endereços</a></li>

        <li><strong><i class="bi bi-gear" aria-hidden="true"></i> Sistema</strong></li>
        <li><a href="/funcionario/index">Funcionários</a></li>
        <li><a href="/permissao/index">Permissões</a></li>
        <li><a href="/log/index">Logs</a></li>

        <li><strong><i class="bi bi-truck" aria-hidden="true"></i> Logística</strong></li>
        <li><a href="/instalacao/index">Instalações</a></li>
        <li><a href="/metodo-envio/index">Método de Envio</a></li>
        <li><a href="/metodo-pagamento/index">Método de Pagamento</a></li>

        <li><strong><i class="bi bi-chat-dots" aria-hidden="true"></i> Comunicação</strong></li>
        <li><a href="/notificacao/index">Notificações</a></li>
        <li><a href="/mensagem/index">Mensagens</a></li>

        <li><strong><i class="bi bi-star" aria-hidden="true"></i> Avaliações</strong></li>
        <li><a href="/avaliacao/index">Avaliações</a></li>

        <li><strong><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sessão</strong></li>
       <li>
    <a href="/site/logout" data-method="post">
        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
        Logout (<?= Html::encode(Yii::$app->user->identity->nome) ?>)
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

    // Fecha a sidebar se clicar fora (somente em mobile)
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

</script>
<?php $this->endPage() ?>
</body>
</html>
