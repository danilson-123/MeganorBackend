<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avaliacao}}`.
 */
class m250509_093013_create_avaliacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avaliacao}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'id_variacaoproduto' => $this->integer()->notNull(),
            'comentario' => $this->text(),
            'pontuacao' => $this->integer()->notNull(),
            'data_avaliacao' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-avaliacao-cliente',
            '{{%avaliacao}}',
            'id_cliente',
            '{{%cliente}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-avaliacao-variacaoproduto',
            '{{%avaliacao}}',
            'id_variacaoproduto',
            '{{%variacaoproduto}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-avaliacao-cliente', '{{%avaliacao}}');
        $this->dropForeignKey('fk-avaliacao-variacaoproduto', '{{%avaliacao}}');
        $this->dropTable('{{%avaliacao}}');
    }
}

