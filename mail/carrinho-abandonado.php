<?php
/* @var $nome string */
?>

<p>Olá <?= htmlspecialchars($nome) ?>,</p>

<p>Notamos que você deixou produtos no seu carrinho na Meganor e ainda não concluiu a compra.</p>

<p><strong>Ainda dá tempo!</strong> Clique no botão abaixo para concluir seu pedido:</p>

<p>
    <a href="https://meganor.pt/carrinho" style="background-color:#28a745;color:#fff;padding:10px 20px;text-decoration:none;border-radius:5px;">
        Finalizar Compra
    </a>
</p>

<p>Atenciosamente,<br>Meganor</p>
