<?php

namespace backend\controllers;

use Yii;
use yii\base\DynamicModel;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use yii\filters\AccessControl;

class HelpersController extends SiteController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['detailschanger'],
                        'roles' => ['admin'],
                    ],
                ],
            ],
        ];
    }
    public function actionDetailschanger()
    {
        $model = new DynamicModel(['task1_id', 'task2_id']);
        $model->addRule(['task1_id', 'task2_id'], 'required')
            ->addRule(['task1_id', 'task2_id'], 'integer');

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $task1_id = $model->task1_id;
            $task2_id = $model->task2_id;

            $details1 = PlannedTaskDetail::find()->where(['task_id' => $task1_id])->all();
            $details2 = PlannedTaskDetail::find()->where(['task_id' => $task2_id])->all();

            // $transaction = Yii::$app->db->beginTransaction();
            try {
                foreach ($details1 as $detail) {
                    $detail->scenario = PlannedTaskDetail::SCENARIO_ADMIN;
                    $detail->task_id = $task2_id;
                    $detail->save();
                }

                foreach ($details2 as $detail) {
                    $detail->scenario = PlannedTaskDetail::SCENARIO_ADMIN;
                    $detail->task_id = $task1_id;
                    $detail->save();
                }

                $task1 = PlannedTask::find()->where(['id' => $task1_id])->one();
                $task2 = PlannedTask::find()->where(['id' => $task2_id])->one();

                if ($task1 && $task2) {
                    // Сохраняем значения task1
                    $temp = [
                        'min_weight' => $task1->min_weight,
                        'count_details_bush' => $task1->count_details_bush,
                        'count_bush' => $task1->count_bush,
                    ];

                    // Переносим значения task2 -> task1
                    $task1->min_weight = $task2->min_weight;
                    $task1->count_details_bush = $task2->count_details_bush;
                    $task1->count_bush = $task2->count_bush;
                    $task1->save();

                    // Переносим temp -> task2
                    $task2->min_weight = $temp['min_weight'];
                    $task2->count_details_bush = $temp['count_details_bush'];
                    $task2->count_bush = $temp['count_bush'];
                    $task2->save();
                }


                //$transaction->commit();
                Yii::$app->session->setFlash('success', 'Опоки успешно обменены между задачами.');
            } catch (\Throwable $e) {
                //$transaction->rollBack();
                Yii::$app->session->setFlash('error', 'Ошибка при обмене: ' . $e->getMessage());
            }

            return $this->refresh();
        }

        $taskList = PlannedTask::find()
            ->select(['id', 'date']) // Замените 'name' на нужное поле, если его нет
            ->indexBy('id')
            ->column();

        return $this->render('detailschanger', [
            'model' => $model,
            'taskList' => $taskList,
        ]);
    }
}
