<?php

use yii\db\Migration;

class m250604_091034_add_peso_to_produto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
$this->addColumn('produto', 'peso', $this->decimal(6,2)->notNull()->defaultValue(0.00)->after('preco'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('produto', 'peso');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250604_091034_add_peso_to_produto cannot be reverted.\n";

        return false;
    }
    */
}
