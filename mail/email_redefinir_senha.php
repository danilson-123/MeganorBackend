<?php
use yii\helpers\Html;

/** @var \app\models\Cliente $cliente */

$frontendUrl = $_ENV['FRONTEND_URL'] ?? 'http://localhost:3000';
$link = $frontendUrl . '/redefinir-senha?token=' . urlencode($cliente->token_redefinir_senha);
?>

<p>Olá <?= Html::encode($cliente->nome) ?>,</p>

<p>Recebemos um pedido para redefinir a sua palavra-passe.</p>

<p>
  Clique no link abaixo para criar uma nova:<br><br>
  <a href="<?= Html::encode($link) ?>">Redefinir palavra-passe</a>
</p>

<p>Se não foi você que fez este pedido, ignore este email.</p>

<p>Obrigado,<br>Meganor</p>
