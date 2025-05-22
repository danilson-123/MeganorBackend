<?php
use yii\helpers\Html;

$logoPath = Yii::getAlias('@webroot') . '/images/meganor-logo.webp';
?>

<div style="text-align: center; margin-bottom: 20px;">
    <img src="file://<?= $logoPath ?>" width="180" alt="Logo Meganor">
</div>

<h2 style="text-align: center;">Relatório de Produtos</h2>

<?php foreach ($produtos as $produto): ?>
    <div style="border:1px solid #ccc; border-radius:6px; padding:10px; margin-bottom:20px; font-size: 12px;">
        <table width="100%" cellpadding="5">
            <tr>
                <td width="140" valign="top">
                    <?php if ($produto->imagem): ?>
                        <img src="file://<?= Yii::getAlias('@webroot') . '/' . $produto->imagem ?>" width="130" style="border: 1px solid #ddd;" alt="Imagem Produto">
                    <?php else: ?>
                        <div style="width:130px;height:130px;background:#f2f2f2;text-align:center;line-height:130px;color:#888;">Sem imagem</div>
                    <?php endif; ?>
                </td>
                <td valign="top">
                    <strong>Nome:</strong> <?= Html::encode($produto->nome) ?><br>
                    <strong>Descrição:</strong> <?= Html::encode($produto->descricao) ?><br>
                    <strong>Marca:</strong> <?= Html::encode($produto->marca ?? '-') ?><br>
                    <strong>Categoria:</strong> <?= Html::encode($produto->categoria->nome ?? '-') ?><br>
                    <strong>Preço:</strong> € <?= number_format($produto->preco, 2, ',', '.') ?><br>
                    <strong>Disponibilidade:</strong> 
                    <?= $produto->disponivel ? '✅ Disponível' : '❌ Indisponível' ?>
                </td>
            </tr>
        </table>
    </div>
<?php endforeach; ?>

