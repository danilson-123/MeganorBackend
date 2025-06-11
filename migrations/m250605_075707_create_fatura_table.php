<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%fatura}}`.
 */
class m250605_075707_create_fatura_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       {
        $this->createTable('{{%fatura}}', [
            'id_fatura' => $this->primaryKey(),
            'id_pedido' => $this->integer()->notNull()->unique(),
            'data_emissao' => $this->dateTime()->notNull(),
            'total' => $this->decimal(10, 2)->notNull(),
            'desconto_aplicado' => $this->decimal(5, 2)->defaultValue(0),

            // Status financeiro da fatura
            'status' => "ENUM('emitida', 'paga' , 'cancelada') DEFAULT 'emitida'",

            // Nome do PDF gerado (opcional)
            'pdf_gerado' => $this->string(),

            // Registo automático de datas
            'criado_em' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'atualizado_em' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        // Chave estrangeira para tabela de pedidos
        $this->addForeignKey(
            'fk-fatura-pedido',
            '{{%fatura}}',
            'id_pedido',
            '{{%pedido}}',
            'id_pedido',
            'CASCADE'
        );
    }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-fatura-pedido', '{{%fatura}}');
        $this->dropTable('{{%fatura}}');
    }
}
