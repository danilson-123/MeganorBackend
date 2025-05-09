<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%instalacao}}`.
 */
class m250509_093020_create_instalacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%instalacao}}', [
            'id' => $this->primaryKey(),
            'id_pedido' => $this->integer()->notNull(),
            'data_agendada' => $this->dateTime()->notNull(),
            'concluida' => $this->boolean()->defaultValue(false),
        ]);

        $this->addForeignKey(
            'fk-instalacao-pedido',
            '{{%instalacao}}',
            'id_pedido',
            '{{%pedido}}',
            'id',
            'CASCADE'
        );
    }
    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-instalacao-pedido', '{{%instalacao}}');
        $this->dropTable('{{%instalacao}}');
    }
}
