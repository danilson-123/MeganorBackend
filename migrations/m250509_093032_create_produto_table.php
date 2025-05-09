<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%produto}}`.
 */
class m250509_093032_create_produto_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%produto}}', [
            'id' => $this->primaryKey(),
            'id_categoria' => $this->integer()->notNull(),
            'descricao' => $this->text(),
            'preco' => $this->decimal(10, 2)->notNull(),
            'stock' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime(),
        ]);

        $this->addForeignKey(
            'fk-produto-categoria',
            '{{%produto}}',
            'id_categoria',
            '{{%categoria}}',
            'id',
            'CASCADE'
        );
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-produto-categoria', '{{%produto}}');
        $this->dropTable('{{%produto}}');
    }
}
