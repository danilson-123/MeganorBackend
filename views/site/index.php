<?php

use yii\helpers\Html;

$this->title = 'Painel Administrativo - Meganor';
$this->registerCss(<<<CSS
    html, body {
        overflow: hidden;
        height: 100%;
    }
CSS);
?>

<div class="container mt-5 text-center">
     <img src="/images/meganor-logo.webp" alt="Meganor" class="img-fluid mb-4" style="max-height: 80px;">

    <h1 class="display-5 fw-bold text-dark">Automatize o seu mundo com confiança</h1>
    <p class="lead text-muted">Soluções em portas automáticas, motores e segurança inteligente.</p>

    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h4 class="card-title mb-3 text-danger">Área Administrativa</h4>
                    <p class="card-text text-secondary">
                        Acesse o sistema interno da Meganor para gerir encomendas, clientes e produtos com segurança e eficiência.
                    </p>
                    <?= Html::a('Entrar no Sistema', ['site/login'], ['class' => 'btn btn-danger btn-lg mt-2']) ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 text-muted small">
        <p>&copy; <?= date('Y') ?> Meganor. Todos os direitos reservados.</p>
    </footer>
</div>
