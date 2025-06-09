<?php

use yii\db\Migration;

class m250605_170106_add_promocao_fields_to_categoria_produto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
  $this->addColumn('categoria', 'promo_ativa', $this->boolean()->defaultValue(false));
        $this->addColumn('produto', 'em_promocao', $this->boolean()->defaultValue(false));
        $this->addColumn('produto', 'percentual_desconto', $this->decimal(5,2)->defaultValue(null));
        $this->addColumn('produto', 'preco_promocional', $this->decimal(10,2)->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('categoria', 'promo_ativa');
        $this->dropColumn('produto', 'em_promocao');
        $this->dropColumn('produto', 'percentual_desconto');
        $this->dropColumn('produto', 'preco_promocional');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250605_170106_add_promocao_fields_to_categoria_produto cannot be reverted.\n";

        return false;
    }
    */
}
