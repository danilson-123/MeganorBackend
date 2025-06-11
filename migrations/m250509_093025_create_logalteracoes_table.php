<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%logalteracoes}}`.
 */
class m250509_093025_create_logalteracoes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%logalteracoes}}', [
            'id' => $this->primaryKey(),
            'id_funcionario' => $this->integer()->notNull(),
            'entidade' => $this->string(100)->notNull(),
            'descricao' => $this->text(),
            'data' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-logalteracoes-funcionario',
            '{{%logalteracoes}}',
            'id_funcionario',
            '{{%funcionario}}',
            'id',
            'CASCADE'
        );
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-logalteracoes-funcionario', '{{%logalteracoes}}');
        $this->dropTable('{{%logalteracoes}}');
    }
}
