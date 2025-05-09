<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%metodopagamento}}`.
 */
class m250509_093028_create_metodopagamento_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%metodopagamento}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull(),
            'ativo' => $this->boolean()->defaultValue(true),
        ]);
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%metodopagamento}}');
    }
}
