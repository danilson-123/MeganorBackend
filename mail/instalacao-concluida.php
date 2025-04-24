<?php
use yii\helpers\Html;
/** @var string $nome */
/** @var string $data */
/** @var string $hora */
?>

<p>Olá <?= Html::encode($nome) ?>,</p>

<p>Parabéns! Informamos que a instalação do seu pedido foi concluída com sucesso em:</p>
<p><strong>Data:</strong> <?= Html::encode($data) ?><br>
<strong>Hora:</strong> <?= Html::encode($hora) ?></p>

<p>Esperamos que esteja satisfeito com o serviço prestado. Qualquer dúvida, estamos à disposição!</p>

<p>Atenciosamente,<br><strong>Meganor</strong></p>
