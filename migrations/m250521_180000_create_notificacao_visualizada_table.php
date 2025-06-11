<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%notificacao_visualizada}}`.
 */
class m250521_180000_create_notificacao_visualizada_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%notificacao_visualizada}}', [
            'id' => $this->primaryKey(),
            'id_notificacao' => $this->integer()->notNull(),
            'id_funcionario' => $this->integer()->notNull(),
            'visualizado_em' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-notificacao_visualizada-notificacao',
            '{{%notificacao_visualizada}}',
            'id_notificacao',
            '{{%notificacao}}',
            'id_notificacao',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-notificacao_visualizada-funcionario',
            '{{%notificacao_visualizada}}',
            'id_funcionario',
            '{{%funcionario}}',
            'id_funcionario',
            'CASCADE'
        );

        $this->createIndex(
            'idx-notificacao_funcionario-unique',
            '{{%notificacao_visualizada}}',
            ['id_notificacao', 'id_funcionario'],
            true
        );
    }

    public function safeDown()
    {
        $this->dropTable('{{%notificacao_visualizada}}');
    }
}
