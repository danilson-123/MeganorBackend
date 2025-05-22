<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avaliacao_visualizada}}`.
 */
class m250522_110241_create_avaliacao_visualizada_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avaliacao_visualizada}}', [
            'id_avaliacao' => $this->integer()->notNull(),
            'id_funcionario' => $this->integer()->notNull(),
            'data_visualizacao' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'PRIMARY KEY(id_avaliacao, id_funcionario)',
        ]);

        $this->addForeignKey(
            'fk_avaliacao_visualizada_avaliacao',
            '{{%avaliacao_visualizada}}',
            'id_avaliacao',
            '{{%avaliacao}}',
            'id_avaliacao',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_avaliacao_visualizada_funcionario',
            '{{%avaliacao_visualizada}}',
            'id_funcionario',
            '{{%funcionario}}',
            'id_funcionario',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_avaliacao_visualizada_avaliacao', '{{%avaliacao_visualizada}}');
        $this->dropForeignKey('fk_avaliacao_visualizada_funcionario', '{{%avaliacao_visualizada}}');
        $this->dropTable('{{%avaliacao_visualizada}}');
    }
}
