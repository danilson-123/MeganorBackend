<?php

use yii\db\Migration;

class m250627_094917_add_nif_to_cliente extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       $this->addColumn('cliente', 'nif', $this->string(20)->after('telefone'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('cliente', 'nif');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250627_094917_add_nif_to_cliente cannot be reverted.\n";

        return false;
    }
    */
}
