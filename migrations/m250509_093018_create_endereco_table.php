<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%endereco}}`.
 */
class m250509_093018_create_endereco_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%endereco}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'rua' => $this->string(255),
            'cidade' => $this->string(100),
            'codigo_postal' => $this->string(20),
            'pais' => $this->string(100),
        ]);

        $this->addForeignKey(
            'fk-endereco-cliente',
            '{{%endereco}}',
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
        $this->dropForeignKey('fk-endereco-cliente', '{{%endereco}}');
        $this->dropTable('{{%endereco}}');
    }
}
