<?php

use yii\db\Migration;

class m250523_151246_add_entidade_afetada_to_logalteracoes extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
        {
        $this->addColumn('{{%logalteracoes}}', 'entidade_afetada', $this->string(100)->after('entidade'));
        $this->addColumn('{{%logalteracoes}}', 'id_entidade', $this->integer()->after('entidade_afetada'));
    }


    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
       {
        $this->dropColumn('{{%logalteracoes}}', 'entidade_afetada');
        $this->dropColumn('{{%logalteracoes}}', 'id_entidade');
    }
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250523_151246_add_entidade_afetada_to_logalteracoes cannot be reverted.\n";

        return false;
    }
    */
}
