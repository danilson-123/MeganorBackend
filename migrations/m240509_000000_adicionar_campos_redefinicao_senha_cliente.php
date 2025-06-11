<?php

use yii\db\Migration;

/**
 * Adiciona os campos para redefinir palavra-passe na tabela 'cliente'.
 */
class m240509_000000_adicionar_campos_redefinicao_senha_cliente extends Migration
{
    /**
     * Aplica as alterações à base de dados.
     */
    public function safeUp()
    {
        $this->addColumn('{{%cliente}}', 'token_redefinir_senha', $this->string()->unique()->after('senha'));
        $this->addColumn('{{%cliente}}', 'expira_em', $this->integer()->after('token_redefinir_senha'));
    }

    /**
     * Reverte as alterações à base de dados.
     */
    public function safeDown()
    {
        $this->dropColumn('{{%cliente}}', 'expira_em');
        $this->dropColumn('{{%cliente}}', 'token_redefinir_senha');
    }
}