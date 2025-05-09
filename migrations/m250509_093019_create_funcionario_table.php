<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%funcionario}}`.
 */
class m250509_093019_create_funcionario_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%funcionario}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull(),
            'email' => $this->string()->notNull()->unique(),
            'senha' => $this->string()->notNull(),
            'perfil' => "ENUM('secretario', 'gerente') NOT NULL",
            'ativo' => $this->boolean()->defaultValue(true),
        ]);
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%funcionario}}');
    }
}
