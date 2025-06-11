<?php

use yii\db\Migration;

class m250604_104524_add_solicita_perfil_profissional_to_cliente extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
      $this->addColumn('cliente', 'solicita_perfil_profissional', $this->boolean()->defaultValue(false));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       $this->dropColumn('cliente', 'solicita_perfil_profissional');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250604_104524_add_solicita_perfil_profissional_to_cliente cannot be reverted.\n";

        return false;
    }
    */
}
