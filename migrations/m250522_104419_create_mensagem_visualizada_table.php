<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%mensagem_visualizada}}`.
 */
class m250522_104419_create_mensagem_visualizada_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->createTable('{{%mensagem_visualizada}}', [
            'id_mensagem' => $this->integer()->notNull(),
            'id_funcionario' => $this->integer()->notNull(),
            'data_visualizacao' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'PRIMARY KEY(id_mensagem, id_funcionario)',
        ]);

        // fk para mensagem
        $this->addForeignKey(
            'fk-mensagem_visualizada-id_mensagem',
            '{{%mensagem_visualizada}}',
            'id_mensagem',
            '{{%mensagem}}',
            'id_mensagem',
            'CASCADE'
        );

        // fk para funcionario
        $this->addForeignKey(
            'fk-mensagem_visualizada-id_funcionario',
            '{{%mensagem_visualizada}}',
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
        $this->dropForeignKey('fk-mensagem_visualizada-id_mensagem', '{{%mensagem_visualizada}}');
        $this->dropForeignKey('fk-mensagem_visualizada-id_funcionario', '{{%mensagem_visualizada}}');
        $this->dropTable('{{%mensagem_visualizada}}');
    }
}
