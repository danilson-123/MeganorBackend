<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%lembrete_carrinho}}`.
 */
class m250509_093024_create_lembrete_carrinho_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%lembrete_carrinho}}', [
            'id' => $this->primaryKey(),
            'id_carrinho' => $this->integer()->notNull(),
            'data_envio' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-lembrete-carrinho',
            '{{%lembrete_carrinho}}',
            'id_carrinho',
            '{{%carrinho}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-lembrete-carrinho', '{{%lembrete_carrinho}}');
        $this->dropTable('{{%lembrete_carrinho}}');
    }
}
