<?php
/** @var string $nome */
/** @var string $assunto */
/** @var string $conteudo */

use yii\helpers\Html;
?>

<h2>Nova Mensagem de Cliente - Meganor</h2>

<p><strong>De:</strong> <?= Html::encode($nome) ?></p>
<p><strong>Assunto:</strong> <?= Html::encode($assunto) ?></p>
<p><?= nl2br(Html::encode($conteudo)) ?></p>

<hr>
<p>Este e-mail foi gerado automaticamente pelo sistema da Meganor.</p>
