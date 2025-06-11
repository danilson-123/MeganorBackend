<?php

use yii\db\Migration;

/**
 * Class m25052025_renomear_stock_para_disponivel_em_produto
 *
 * Renomeia o campo 'stock' para 'disponivel' na tabela 'produto'
 */
class m250520_095304_m25052025_renomear_stock_para_disponivel_em_produto extends Migration
{
    public function up()
    {
        // Renomear o campo de stock para disponivel
        $this->renameColumn('produto', 'stock', 'disponivel');

        // Alterar o tipo para booleano e definir valor padrão como true (1)
        $this->alterColumn('produto', 'disponivel', $this->boolean()->notNull()->defaultValue(1));
    }

    public function down()
    {
        // Reverter para inteiro
        $this->alterColumn('produto', 'disponivel', $this->integer()->defaultValue(null));

        // Renomear de volta para stock
        $this->renameColumn('produto', 'disponivel', 'stock');
    }
}
