<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%permissao}}`.
 */
class m250509_093031_create_permissao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%permissao}}', [
            'id' => $this->primaryKey(),
            'id_funcionario' => $this->integer()->notNull(),
            'acao' => $this->string(255)->notNull(),
        ]);

        $this->addForeignKey(
            'fk-permissao-funcionario',
            '{{%permissao}}',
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
        $this->dropForeignKey('fk-permissao-funcionario', '{{%permissao}}');
        $this->dropTable('{{%permissao}}');
    }
}
