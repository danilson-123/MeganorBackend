<?php

use yii\db\Migration;

/**
 * Handles renaming column `motor` to `marca` in table `variacaoproduto`.
 */
class m250515_092833_rename_motor_to_marca_in_variacaoproduto extends Migration
{
    public function safeUp()
    {
        $this->renameColumn('{{%variacaoproduto}}', 'motor', 'marca');
    }

    public function safeDown()
    {
        $this->renameColumn('{{%variacaoproduto}}', 'marca', 'motor');
    }
}
