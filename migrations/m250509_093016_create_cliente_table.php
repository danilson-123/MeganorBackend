<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%cliente}}`.
 */
class m250509_093016_create_cliente_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%cliente}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull(),
            'email' => $this->string()->notNull()->unique(),
            'senha' => $this->string()->notNull(),
            'telefone' => $this->string(15),
            'data_registo' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'ultimo_acesso' => $this->dateTime(),
            'ativo' => $this->boolean()->defaultValue(true),
        ]);
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%cliente}}');
    }
}
