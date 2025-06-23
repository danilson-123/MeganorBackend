<?php

use yii\db\Migration;

class m250623_092555_add_desconto_base_to_produto_table extends Migration
{ 
    /**
     * {@inheritdoc}
     */
   /*  public function safeUp()
    {

    }

    /**
     * {@inheritdoc}
     */
   /*  public function safeDown()
    {
        echo "m250623_092555_add_desconto_base_to_produto_table cannot be reverted.\n";

        return false;
    }
 */
    
    // Use up()/down() to run migration code without a transaction.
    public function up()
{
    $this->addColumn('produto', 'desconto_base', $this->decimal(5,2)->defaultValue(0.00));
}

public function down()
{
    $this->dropColumn('produto', 'desconto_base');
}

}
