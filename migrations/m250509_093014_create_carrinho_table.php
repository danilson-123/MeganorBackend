<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%carrinho}}`.
 */
class m250509_093014_create_carrinho_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%carrinho}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'data_criacao' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-carrinho-cliente',
            '{{%carrinho}}',
            'id_cliente',
            '{{%cliente}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-carrinho-cliente', '{{%carrinho}}');
        $this->dropTable('{{%carrinho}}');
    }
}
