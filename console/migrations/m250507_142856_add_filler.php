<?php

use yii\db\Migration;

class m250507_142856_add_filler extends Migration
{
    public function safeUp()
    {
        $this->insert('auth_item', [
            'name' => 'filler',
            'description' => 'Заливщик',
            'type' => 1,
            'created_at' => time(),
            'updated_at' => time(),
        ]);

    }

    public function safeDown()
    {
        $this->delete('auth_item', ['name' => 'filler']);

    }

}
