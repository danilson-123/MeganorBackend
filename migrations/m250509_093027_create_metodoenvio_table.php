<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%metodoenvio}}`.
 */
class m250509_093027_create_metodoenvio_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%metodoenvio}}', [
            'id' => $this->primaryKey(),
            'nome' => $this->string(100)->notNull(),
            'prazo_estimado' => $this->string(100),
            'ativo' => $this->boolean()->defaultValue(true),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%metodoenvio}}');
    }
}
