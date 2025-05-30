<?php

use yii\db\Migration;

class m250530_095902_add_manual_and_video_to_variacaoproduto extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%variacaoproduto}}', 'manual_instrucao', $this->string()->null()->after('cor'));
        $this->addColumn('{{%variacaoproduto}}', 'video_instalacao', $this->string()->null()->after('manual_instrucao'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%variacaoproduto}}', 'video_instalacao');
        $this->dropColumn('{{%variacaoproduto}}', 'manual_instrucao');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250530_095902_add_manual_and_video_to_variacaoproduto cannot be reverted.\n";

        return false;
    }
    */
}
