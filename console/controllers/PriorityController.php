<?php

namespace console\controllers;

use backend\models\db\PlannedTask;
use yii\console\Controller;


class PriorityController extends Controller
{
    public function actionStart()
    {


        $tasks = PlannedTask::find()->all();
        foreach ($tasks as $task) {
            $task->priority = $task->id;
            $task->save();
        }

        echo "Tasks success.\n";

    }
}