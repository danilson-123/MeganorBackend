<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%itemcarrinho}}`.
 */
class m250509_093022_create_itemcarrinho_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%itemcarrinho}}', [
            'id' => $this->primaryKey(),
            'id_carrinho' => $this->integer()->notNull(),
            'id_variacaoproduto' => $this->integer()->notNull(),
            'quantidade' => $this->integer()->notNull()->defaultValue(1),
        ]);

        $this->addForeignKey(
            'fk-itemcarrinho-carrinho',
            '{{%itemcarrinho}}',
            'id_carrinho',
            '{{%carrinho}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-itemcarrinho-variacaoproduto',
            '{{%itemcarrinho}}',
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
        $this->dropForeignKey('fk-itemcarrinho-carrinho', '{{%itemcarrinho}}');
        $this->dropForeignKey('fk-itemcarrinho-variacaoproduto', '{{%itemcarrinho}}');
        $this->dropTable('{{%itemcarrinho}}');
    }
}
