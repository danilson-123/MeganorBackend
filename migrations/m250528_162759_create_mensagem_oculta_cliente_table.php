<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%mensagem_oculta_cliente}}`.
 */
class m250528_162759_create_mensagem_oculta_cliente_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
         $this->createTable('{{%mensagem_oculta_cliente}}', [
            'id' => $this->primaryKey(),
            'id_mensagem' => $this->integer()->notNull(),
            'id_cliente' => $this->integer()->notNull(),
            'ocultada_em' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Foreign Keys
        $this->addForeignKey(
            'fk_mensagem_oculta_mensagem',
            '{{%mensagem_oculta_cliente}}',
            'id_mensagem',
            '{{%mensagem}}',
            'id_mensagem',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_mensagem_oculta_cliente',
            '{{%mensagem_oculta_cliente}}',
            'id_cliente',
            '{{%cliente}}',
            'id_cliente',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk_mensagem_oculta_mensagem', '{{%mensagem_oculta_cliente}}');
        $this->dropForeignKey('fk_mensagem_oculta_cliente', '{{%mensagem_oculta_cliente}}');
        $this->dropTable('{{%mensagem_oculta_cliente}}');
    }
}
