<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%variacaoproduto}}`.
 */
class m250509_093033_create_variacaoproduto_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%variacaoproduto}}', [
            'id' => $this->primaryKey(),
            'id_produto' => $this->integer()->notNull(),
            'cor' => $this->string(50),
            'tamanho' => $this->string(50),
            'motor' => $this->string(50),
        ]);

        $this->addForeignKey(
            'fk-variacaoproduto-produto',
            '{{%variacaoproduto}}',
            'id_produto',
            '{{%produto}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-variacaoproduto-produto', '{{%variacaoproduto}}');
        $this->dropTable('{{%variacaoproduto}}');
    }
}
