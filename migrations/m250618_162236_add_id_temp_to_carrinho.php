<?php

use yii\db\Migration;

class m250618_162236_add_id_temp_to_carrinho extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 $this->addColumn('{{%carrinho}}', 'id_temp', $this->string(64)->null()->after('id_cliente'));

        // Garante que não há duplicados entre cliente e id_temp
        $this->createIndex(
            'idx_carrinho_id_cliente_id_temp',
            '{{%carrinho}}',
            ['id_cliente', 'id_temp'],
            true // unique
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
          $this->dropIndex('idx_carrinho_id_cliente_id_temp', '{{%carrinho}}');
        $this->dropColumn('{{%carrinho}}', 'id_temp');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250618_162236_add_id_temp_to_carrinho cannot be reverted.\n";

        return false;
    }
    */
}
