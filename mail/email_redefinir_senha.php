<?php

use yii\helpers\Html;
?>
<p>Olá <?= Html::encode($cliente->nome) ?>,</p>

<p>Recebemos um pedido para redefinir a sua palavra-passe.</p>

<p>Clique no link abaixo para criar uma nova:</p>

<p><?= Html::a('Redefinir palavra-passe', Yii::$app->urlManager->createAbsoluteUrl(['site/redefinir-senha', 'token' => $cliente->token_redefinir_senha])) ?></p>

<p>Se não foi você que fez este pedido, ignore este email.</p>

<p>Obrigado,<br>Meganor</p>