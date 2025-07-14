<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%marca}}`.
 */
class m250714_141729_create_marca_table extends Migration
{
    /**
     * {@inheritdoc}
     */
   public function safeUp()
    {
        $this->createTable('{{%marca}}', [
            'id_marca' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull()->unique(),
            'imagem' => $this->string(255)->defaultValue(null),
            'total_produtos' => $this->integer()->defaultValue(0),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Exemplo: se quiseres já ligar à tabela produto
        $this->addColumn('{{%produto}}', 'id_marca', $this->integer()->defaultValue(null));
        $this->addForeignKey(
            'fk-produto-id_marca',
            '{{%produto}}',
            'id_marca',
            '{{%marca}}',
            'id_marca',
            'SET NULL',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-produto-id_marca', '{{%produto}}');
        $this->dropColumn('{{%produto}}', 'id_marca');
        $this->dropTable('{{%marca}}');
    }
}
