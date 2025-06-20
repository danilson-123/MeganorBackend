<?php

use yii\db\Migration;

class m250620_101411_add_id_produto_to_itemcarrinho extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
           $this->addColumn('{{%itemcarrinho}}', 'id_produto', $this->integer()->null());

        $this->addForeignKey(
            'fk-itemcarrinho-id_produto',
            '{{%itemcarrinho}}',
            'id_produto',
            '{{%produto}}',
            'id_produto',
            'SET NULL',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
         $this->dropForeignKey(
            'fk-itemcarrinho-id_produto',
            '{{%itemcarrinho}}'
        );

        $this->dropColumn('{{%itemcarrinho}}', 'id_produto');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250620_101411_add_id_produto_to_itemcarrinho cannot be reverted.\n";

        return false;
    }
    */
}
