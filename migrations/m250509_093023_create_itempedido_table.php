<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%itempedido}}`.
 */
class m250509_093023_create_itempedido_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%itempedido}}', [
            'id' => $this->primaryKey(),
            'id_pedido' => $this->integer()->notNull(),
            'id_variacaoproduto' => $this->integer()->notNull(),
            'quantidade' => $this->integer()->notNull(),
            'preco_unitario' => $this->decimal(10, 2)->notNull(),
        ]);

        $this->addForeignKey(
            'fk-itempedido-pedido',
            '{{%itempedido}}',
            'id_pedido',
            '{{%pedido}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-itempedido-variacaoproduto',
            '{{%itempedido}}',
            'id_variacaoproduto',
            '{{%variacaoproduto}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-itempedido-pedido', '{{%itempedido}}');
        $this->dropForeignKey('fk-itempedido-variacaoproduto', '{{%itempedido}}');
        $this->dropTable('{{%itempedido}}');
    }
}
