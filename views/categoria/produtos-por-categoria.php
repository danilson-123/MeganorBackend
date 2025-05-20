<?php
use yii\helpers\Html;

$this->title = "Produtos em " . Html::encode($categoria->nome);
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php if (empty($produtos)) : ?>
    <p>Nenhum produto encontrado nesta categoria.</p>
<?php else : ?>
    <ul>
        <?php foreach ($produtos as $produto): ?>
            <li>
                <strong><?= Html::encode($produto->nome) ?></strong><br>
                <?= Html::encode($produto->descricao) ?><br>
                Preço: <?= Yii::$app->formatter->asCurrency($produto->preco) ?><br>
                Disponivel: <?= Html::encode($produto->disponivel) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
