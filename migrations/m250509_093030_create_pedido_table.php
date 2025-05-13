<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%pedido}}`.
 */
class m250509_093030_create_pedido_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%pedido}}', [
            'id' => $this->primaryKey(),
            'id_cliente' => $this->integer()->notNull(),
            'id_endereco' => $this->integer()->notNull(),
            'id_metodopagamento' => $this->integer()->notNull(),
            'id_metodoenvio' => $this->integer()->notNull(),
            'status' => $this->string(50)->defaultValue('Pendente'),
            'total' => $this->decimal(10,2)->notNull(),
            'pagamento_confirmado' => $this->boolean()->defaultValue(false),
            'data_confirmacao_pagamento' => $this->dateTime(),
            'data_criacao' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey('fk-pedido-cliente', '{{%pedido}}', 'id_cliente', '{{%cliente}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-pedido-endereco', '{{%pedido}}', 'id_endereco', '{{%endereco}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-pedido-metodopagamento', '{{%pedido}}', 'id_metodopagamento', '{{%metodopagamento}}', 'id', 'CASCADE');
        $this->addForeignKey('fk-pedido-metodoenvio', '{{%pedido}}', 'id_metodoenvio', '{{%metodoenvio}}', 'id', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-pedido-cliente', '{{%pedido}}');
        $this->dropForeignKey('fk-pedido-endereco', '{{%pedido}}');
        $this->dropForeignKey('fk-pedido-metodopagamento', '{{%pedido}}');
        $this->dropForeignKey('fk-pedido-metodoenvio', '{{%pedido}}');
        $this->dropTable('{{%pedido}}');
    }

}
