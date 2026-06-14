<?php

use yii\db\Migration;

class m250507_143353_add_table_planned_tasks_users extends Migration
{

    public function safeUp()
    {

        $this->createTable('planned_tasks_users', [
            'id' => $this->primaryKey(),
            'task_id' => $this->integer(),
            'user_id' => $this->integer(),
            'created_at' => $this->timestamp()->defaultExpression('NOW()'),
            'updated_at' => $this->timestamp()->defaultExpression('NOW()'),
            'role' => $this->string(64)->notNull(),
            'is_deleted' => $this->smallInteger()->defaultValue(0),
        ]);

    }

    public function safeDown()
    {
      $this->dropTable('planned_tasks_users');
    }
}
