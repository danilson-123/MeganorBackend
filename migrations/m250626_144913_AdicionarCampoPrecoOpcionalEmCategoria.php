<?php

use yii\db\Migration;

class m250626_144913_AdicionarCampoPrecoOpcionalEmCategoria extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
       $this->addColumn('{{%categoria}}', 'preco_opcional', $this->boolean()->notNull()->defaultValue(false)->after('promo_ativa'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
          $this->dropColumn('{{%categoria}}', 'preco_opcional');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250626_144913_AdicionarCampoPrecoOpcionalEmCategoria cannot be reverted.\n";

        return false;
    }
    */
}
