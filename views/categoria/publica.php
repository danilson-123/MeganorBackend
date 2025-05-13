<?php

use yii\helpers\Html;

$this->title = 'Categorias Disponíveis';
$this->params['breadcrumbs'][] = $this->title;
?>

<h1><?= Html::encode($this->title) ?></h1>

<ul class="list-group">
    <?php foreach ($categorias as $categoria): ?>
        <li class="list-group-item">
            <strong>
                <?= Html::a(Html::encode($categoria->nome), ['produtos-por-categoria', 'id' => $categoria->id_categoria]) ?>
            </strong><br>
            <?= Html::encode($categoria->descricao) ?>
        </li>
    <?php endforeach; ?>
</ul>
