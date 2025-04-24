<?php
use yii\helpers\Html;
/** @var string $nome */
/** @var string $data */
/** @var string $hora */
?>

<p>Olá <?= Html::encode($nome) ?>,</p>

<p>Informamos que sua instalação foi agendada com sucesso para:</p>
<p><strong>Data:</strong> <?= Html::encode($data) ?><br>
<strong>Hora:</strong> <?= Html::encode($hora) ?></p>

<p>Por favor, esteja disponível no local indicado no seu pedido.</p>

<p>Atenciosamente,<br><strong>Meganor</strong></p>
