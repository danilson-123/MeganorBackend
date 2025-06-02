<?php

use yii\db\Migration;

class m250602_083231_add_ativo_to_variacaoproduto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
   {
        $this->addColumn('variacaoproduto', 'ativo', $this->boolean()->defaultValue(true)->after('cor'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('variacaoproduto', 'ativo');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250602_083231_add_ativo_to_variacaoproduto cannot be reverted.\n";

        return false;
    }
    */
}
