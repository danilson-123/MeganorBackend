<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerMetaTag(['name' => 'description', 'content' => $this->params['meta_description'] ?? '']);
$this->registerMetaTag(['name' => 'keywords', 'content' => $this->params['meta_keywords'] ?? '']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
<?php
NavBar::begin([
    'brandLabel' => Yii::$app->name,
    'brandUrl' => Yii::$app->homeUrl,
    'options' => ['class' => 'navbar-expand-md navbar-dark bg-dark fixed-top'],
]);

// Menus visíveis conforme permissões
echo Nav::widget([
    'options' => ['class' => 'navbar-nav me-auto mb-2 mb-md-0'],
    'items' => array_filter([
        ['label' => 'Home', 'url' => ['/site/index']],

        // Comuns
        Yii::$app->user->can('avaliacao/index') ? ['label' => 'Avaliações', 'url' => ['/avaliacao']] : false,
        Yii::$app->user->can('produto/index') ? ['label' => 'Produtos', 'url' => ['/produto']] : false,
        Yii::$app->user->can('variacaoproduto/index') ? ['label' => 'Variações', 'url' => ['/variacaoproduto']] : false,
        Yii::$app->user->can('pedido/index') ? ['label' => 'Pedidos', 'url' => ['/pedido']] : false,
        Yii::$app->user->can('carrinho/index') ? ['label' => 'Carrinho', 'url' => ['/carrinho']] : false,
        Yii::$app->user->can('itempedido/index') ? ['label' => 'Itens do Pedido', 'url' => ['/itempedido']] : false,
        Yii::$app->user->can('endereco/index') ? ['label' => 'Endereços', 'url' => ['/endereco']] : false,
        !Yii::$app->user->isGuest && Yii::$app->user->identity->perfil === 'cliente'
        ? ['label' => 'Categorias Públicas', 'url' => ['/categoria/publica']]
        : false,
    


        // Administrativos
        Yii::$app->user->can('cliente/index') ? ['label' => 'Clientes', 'url' => ['/cliente']] : false,
        Yii::$app->user->can('funcionario/index') ? ['label' => 'Funcionários', 'url' => ['/funcionario']] : false,
        Yii::$app->user->can('categoria/index') ? ['label' => 'Categorias', 'url' => ['/categoria']] : false,
        Yii::$app->user->can('instalacao/index') ? ['label' => 'Instalações', 'url' => ['/instalacao']] : false,
        Yii::$app->user->can('permissao/index') ? ['label' => 'Permissões', 'url' => ['/permissao']] : false,
        Yii::$app->user->can('logalteracoes/index') ? ['label' => 'Logs', 'url' => ['/logalteracoes']] : false,
        Yii::$app->user->can('configuracao/index') ? ['label' => 'Método de Envio', 'url' => ['/metodoenvio']] : false,
        Yii::$app->user->can('configuracao/index') ? ['label' => 'Método de Pagamento', 'url' => ['/metodopagamento']] : false,

        // Comunicação
        Yii::$app->user->can('notificacao/index') ? ['label' => 'Notificações', 'url' => ['/notificacao']] : false,
        Yii::$app->user->can('mensagem/index') ? ['label' => 'Mensagens', 'url' => ['/mensagem']] : false,

        ['label' => 'Contact', 'url' => ['/site/contact']],
    ]),
]);
// Login/Logout alinhado à direita
echo Nav::widget([
    'options' => ['class' => 'navbar-nav ms-auto mb-2 mb-md-0'],
    'items' => [
        Yii::$app->user->isGuest
            ? ['label' => 'Login', 'url' => ['/site/login']]
            : '<li class="nav-item">'
                . Html::beginForm(['/site/logout'], 'post', ['class' => 'd-flex'])
                . Html::submitButton(
                    'Logout (' . Yii::$app->user->identity->username . ')',
                    ['class' => 'nav-link btn btn-link logout']
                )
                . Html::endForm()
                . '</li>',
    ],
]);

NavBar::end();
?>
</header>

<main id="main" class="flex-shrink-0" role="main">
    <div class="container">
        <?php if (!empty($this->params['breadcrumbs'])): ?>
            <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
        <?php endif ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer id="footer" class="mt-auto py-3 bg-light">
    <div class="container">
        <div class="row text-muted">
            <div class="col-md-6 text-center text-md-start">&copy; My Company <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-end"><?= Yii::powered() ?></div>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
