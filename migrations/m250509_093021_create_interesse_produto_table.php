<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%interesse_produto}}`.
 */
class m250509_093021_create_interesse_produto_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%interesse_produto}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'id_produto' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-interesse-produto-cliente',
            '{{%interesse_produto}}',
            'id_cliente',
            '{{%cliente}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-interesse-produto-produto',
            '{{%interesse_produto}}',
            'id_produto',
            '{{%produto}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-interesse-produto-cliente', '{{%interesse_produto}}');
        $this->dropForeignKey('fk-interesse-produto-produto', '{{%interesse_produto}}');
        $this->dropTable('{{%interesse_produto}}');
    }
}
