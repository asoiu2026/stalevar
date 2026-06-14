<?php

namespace backend\widgets;

use backend\models\db\PlannedTask;
use Yii;
use yii\helpers\ArrayHelper;

class StatusWidget extends \yii\base\Widget
{
    public $transitions;

    public function init()
    {
        parent::init();
    }

    public function run()
    {

    }

    public function renderButtons($interface, $currentStatus)
    {

        if ($interface == 'master') {
            $this->transitions = [
                PlannedTask::CREATED => [PlannedTask::SENT_TO_WORK],
                PlannedTask::SENT_TO_WORK => [],
            ];
        }
        if ($interface == 'molder') {
            $this->transitions = [
                PlannedTask::SENT_FOR_MOLDING => [PlannedTask::FORMING_PROGRESS],
                PlannedTask::FORMING_PROGRESS => [PlannedTask::FAIL_AFL, PlannedTask::FORMING_ERROR, PlannedTask::FORMING_END],
                PlannedTask::FAIL_AFL => [],
                PlannedTask::FORMING_END => [],
                PlannedTask::FORMING_ERROR => [],
            ];
        }


        return ArrayHelper::getValue($this->transitions, $currentStatus, []);
    }

}