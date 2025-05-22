<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%cliente_visualizado}}`.
 */
class m250521_142105_create_cliente_visualizado_table extends Migration
{
    /**
     * {@inheritdoc}
     */
      public function safeUp()
    {
        $this->createTable('{{%cliente_visualizado}}', [
            'id' => $this->primaryKey(),
            'cliente_id' => $this->integer()->notNull(),
            'funcionario_id' => $this->integer()->notNull(),
            'visualizado_em' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-cliente_visualizado-cliente_id',
            '{{%cliente_visualizado}}',
            'cliente_id',
            '{{%cliente}}',
            'id_cliente',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-cliente_visualizado-funcionario_id',
            '{{%cliente_visualizado}}',
            'funcionario_id',
            '{{%funcionario}}',
            'id_funcionario',
            'CASCADE'
        );

        $this->createIndex(
            'idx-cliente_visualizado-unique',
            '{{%cliente_visualizado}}',
            ['cliente_id', 'funcionario_id'],
            true // unique
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-cliente_visualizado-cliente_id', '{{%cliente_visualizado}}');
        $this->dropForeignKey('fk-cliente_visualizado-funcionario_id', '{{%cliente_visualizado}}');
        $this->dropTable('{{%cliente_visualizado}}');
    }
}
