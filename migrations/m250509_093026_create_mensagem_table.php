<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%mensagem}}`.
 */
class m250509_093026_create_mensagem_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%mensagem}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'assunto' => $this->string(255),
            'conteudo' => $this->text(),
            'respondido' => $this->boolean()->defaultValue(false),
        ]);

        $this->addForeignKey(
            'fk-mensagem-cliente',
            '{{%mensagem}}',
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
        $this->dropForeignKey('fk-mensagem-cliente', '{{%mensagem}}');
        $this->dropTable('{{%mensagem}}');
    }
}
