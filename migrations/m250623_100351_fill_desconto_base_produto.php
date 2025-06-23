<?php

use yii\db\Migration;

class m250623_100351_fill_desconto_base_produto extends Migration
{
     public function up()
    {
        // Define desconto_base = 25.00 para todos os produtos
        $this->update('produto', ['desconto_base' => 25.00]);
    }

    public function down()
    {
        // Reverte para 0.00 caso necessário
        $this->update('produto', ['desconto_base' => 0.00]);
    }
}
