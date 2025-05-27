<?php

use yii\db\Migration;

class m250527_143501_create_tabela_notificacao_oculta_cliente extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%notificacao_oculta_cliente}}', [
            'id' => $this->primaryKey(),
            'id_notificacao' => $this->integer()->notNull(),
            'id_cliente' => $this->integer()->notNull(),
            'ocultada_em' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_oculta_notificacao',
            '{{%notificacao_oculta_cliente}}',
            'id_notificacao',
            '{{%notificacao}}',
            'id_notificacao',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_oculta_cliente',
            '{{%notificacao_oculta_cliente}}',
            'id_cliente',
            '{{%cliente}}',
            'id_cliente',
            'CASCADE'
        );

        $this->createIndex(
            'idx-unique-notificacao-cliente',
            '{{%notificacao_oculta_cliente}}',
            ['id_notificacao', 'id_cliente'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropForeignKey('fk_oculta_notificacao', '{{%notificacao_oculta_cliente}}');
        $this->dropForeignKey('fk_oculta_cliente', '{{%notificacao_oculta_cliente}}');
        $this->dropIndex('idx-unique-notificacao-cliente', '{{%notificacao_oculta_cliente}}');
        $this->dropTable('{{%notificacao_oculta_cliente}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250527_143501_create_tabela_notificacao_oculta_cliente cannot be reverted.\n";

        return false;
    }
    */
}
