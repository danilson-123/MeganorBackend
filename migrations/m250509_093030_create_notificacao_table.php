<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%notificacao}}`.
 */
class m250509_093030_create_notificacao_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%notificacao}}', [
            'id' => $this->primaryKey(),
            'titulo' => $this->string(255),
            'mensagem' => $this->text(),
            'tipo' => $this->string(50),
            'lida' => $this->boolean()->defaultValue(false),
            'id_cliente' => $this->integer(),
            'id_funcionario' => $this->integer(),
        ]);

        $this->addForeignKey(
            'fk-notificacao-cliente',
            '{{%notificacao}}',
            'id_cliente',
            '{{%cliente}}',
            'id',
            'SET NULL'
        );

        $this->addForeignKey(
            'fk-notificacao-funcionario',
            '{{%notificacao}}',
            'id_funcionario',
            '{{%funcionario}}',
            'id',
            'SET NULL'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-notificacao-cliente', '{{%notificacao}}');
        $this->dropForeignKey('fk-notificacao-funcionario', '{{%notificacao}}');
        $this->dropTable('{{%notificacao}}');
    }
}
