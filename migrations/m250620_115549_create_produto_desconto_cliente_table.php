<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%produto_desconto_cliente}}`.
 */
class m250620_115549_create_produto_desconto_cliente_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%produto_desconto_cliente}}', [
            'id' => $this->primaryKey(),
            'id_produto' => $this->integer()->notNull(),
            'id_cliente' => $this->integer()->notNull(),
            'percentual_desconto' => $this->decimal(5, 2)->notNull()->defaultValue(0),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Foreign keys
        $this->addForeignKey(
            'fk-produto_desconto_cliente-produto',
            '{{%produto_desconto_cliente}}',
            'id_produto',
            '{{%produto}}',
            'id_produto',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-produto_desconto_cliente-cliente',
            '{{%produto_desconto_cliente}}',
            'id_cliente',
            '{{%cliente}}',
            'id_cliente',
            'CASCADE'
        );

        // Optional: evitar duplicados
        $this->createIndex(
            'idx-unico-produto-cliente',
            '{{%produto_desconto_cliente}}',
            ['id_produto', 'id_cliente'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%produto_desconto_cliente}}');
    }
}
