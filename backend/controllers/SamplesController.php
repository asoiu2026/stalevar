<?php

namespace backend\controllers;

use backend\models\db\Logs;
use backend\models\db\PlannedTask;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class SamplesController extends SiteController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor', 'take'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete', 'take'],
                        'roles' => ['admin', 'master', 'smelter'],
                    ],
                ],
            ],
        ];
    }

    // Кнопка сдать пробу
    public function actionTake($id)
    {

        $task = $this->findTask($id);

        if (!Yii::$app->user->can('admin')) {
            if (date('Y-m-d', strtotime($task->date)) < date('Y-m-d')) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/tasks/view/' . $task->id]);
            }
        }

        $task->status = PlannedTask::LAB_RESEARCH;
        $task->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $task->status);
        Logs::write($task, $action);

        //$action = 'ACTION_TASK_STATUS_'.PlannedTask::LAB_RESEARCH;
        //Logs::write($task, Logs::{$action});
        /*
                $stove_number = preg_replace('/[^0-9]/', '', $task->stoves->name);

                $model = new Samples();
                $model->task_id = $task->id;
                $model->status = Samples::NEW;
                $model->_id = 1 + Samples::find()->where(['task_id' => $id])->count();
                $model->name = $stove_number . '-' . $model->task_id . '-' . $model->_id;
                $model->save();
                */

        return $this->redirect(['/tasks/view/'. $id]);

    }

    protected function findTask($id): PlannedTask
    {
        if (($model =
                PlannedTask::find()
                    ->with('stoves')
                    ->where(['id' => $id])
                    ->one()
            ) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Не найдено.');
    }

}