<?php

use yii\db\Migration;

class m250626_100942_add_id_produto_to_mensagem extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
               $this->addColumn('mensagem', 'id_produto', $this->integer()->null()->after('id_cliente'));

        $this->addForeignKey(
            'fk-mensagem-id_produto',
            'mensagem',
            'id_produto',
            'produto',
            'id_produto',
            'SET NULL', // se produto for apagado, valor fica null
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       
        $this->dropForeignKey('fk-mensagem-id_produto', 'mensagem');
        $this->dropColumn('mensagem', 'id_produto');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250626_100942_add_id_produto_to_mensagem cannot be reverted.\n";

        return false;
    }
    */
}
