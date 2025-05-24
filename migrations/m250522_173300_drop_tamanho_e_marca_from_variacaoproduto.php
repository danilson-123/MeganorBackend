<?php

use yii\db\Migration;

class m250522_173300_drop_tamanho_e_marca_from_variacaoproduto extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $this->dropColumn('{{%variacaoproduto}}', 'tamanho');
        $this->dropColumn('{{%variacaoproduto}}', 'marca');
    }

    /**
     * {@inheritdoc}
     */
      public function safeDown()
    {
        // Reverte a remoção caso necessário
        $this->addColumn('{{%variacaoproduto}}', 'tamanho', $this->string(50));
        $this->addColumn('{{%variacaoproduto}}', 'marca', $this->string(100));
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250522_173300_drop_tamanho_e_marca_from_variacaoproduto cannot be reverted.\n";

        return false;
    }
    */
}
