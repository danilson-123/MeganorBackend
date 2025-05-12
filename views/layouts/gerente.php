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
        display: block;
        padding: 10px 25px;
        color: #ffffff;
        font-size: 14px;
        margin-top: 15px;
    }

    .content {
        margin-left: 230px;
        padding: 80px 30px 30px 30px; /* topo compensando navbar */
    }
</style>

</head>
<body>
<?php $this->beginBody() ?>

<div class="navbar">
    <h4>MEGANOR</h4>
</div>

<div class="wrapper">
    <div class="sidebar">
        <strong>📦 Produtos</strong>
        <a href="/produto/index">Produtos</a>
        <a href="/variacao/index">Variações</a>
        <a href="/categoria/index">Categorias</a>

        <strong>🛒 Encomendas</strong>
        <a href="/pedido/index">Pedidos</a>
        <a href="/item-pedido/index">Itens do Pedido</a>
        <a href="/carrinho/index">Carrinho</a>

        <strong>👤 Clientes</strong>
        <a href="/cliente/index">Clientes</a>
        <a href="/endereco/index">Endereços</a>

        <strong>⚙️ Sistema</strong>
        <a href="/funcionario/index">Funcionários</a>
        <a href="/permissao/index">Permissões</a>
        <a href="/log/index">Logs</a>

        <strong>🚚 Logística</strong>
        <a href="/instalacao/index">Instalações</a>
        <a href="/metodo-envio/index">Método de Envio</a>
        <a href="/metodo-pagamento/index">Método de Pagamento</a>

        <strong>💬 Comunicação</strong>
        <a href="/notificacao/index">Notificações</a>
        <a href="/mensagem/index">Mensagens</a>

        <strong>⭐ Avaliações</strong>
        <a href="/avaliacao/index">Avaliações</a>

        <strong>🔓 Sessão</strong>
        <a href="/site/logout" data-method="post">Logout (<?= Yii::$app->user->identity->email ?>)</a>
    </div>

    <div class="content">
        <?= $content ?>
    </div>
</div>

<?php $this->endBody() ?>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<?php $this->endPage() ?>
</body>
</html>
