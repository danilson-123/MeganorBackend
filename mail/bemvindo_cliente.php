<?php
use yii\helpers\Html;

/** @var string $nome */
/** @var bool $profissional */
?>

<p>Olá <?= Html::encode($nome) ?>,</p>

<p>Bem-vindo(a) à <strong>Meganor</strong>!</p>

<p>Agradecemos por se registar no nosso sistema.</p>

<?php if ($profissional): ?>
    <p>
        Notámos que você solicitou o perfil de <strong>cliente profissional</strong>.
        Nossa equipa irá analisar seu pedido com prioridade. Assim que for aprovado, enviaremos uma notificação por e-mail.
    </p>
<?php else: ?>
    <p>
        Agora pode navegar pelos nossos produtos e realizar suas encomendas com total comodidade.
    </p>
<?php endif; ?>

<p>Qualquer dúvida, estamos à disposição.</p>

<p>Atenciosamente,<br><strong>Meganor</strong></p>
