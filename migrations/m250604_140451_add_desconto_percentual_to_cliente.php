<?php

use yii\db\Migration;

class m250604_140451_add_desconto_percentual_to_cliente extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
 $this->addColumn('cliente', 'desconto_percentual', $this->decimal(5,2)->defaultValue(0)->after('perfil'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
          $this->dropColumn('cliente', 'desconto_percentual');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250604_140451_add_desconto_percentual_to_cliente cannot be reverted.\n";

        return false;
    }
    */
}
