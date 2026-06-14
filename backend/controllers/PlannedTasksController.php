<?php

// deprecated

namespace backend\controllers;

use backend\models\db\Complexes;
use backend\models\db\Details;
use backend\models\db\Logs;
use backend\models\db\Modifiers;
use backend\models\db\Plan;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use backend\models\db\Stoves;
use backend\models\search\PlannedTasksSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class PlannedTasksController extends SiteController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                // 'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'update', 'create', 'delete', 'update-task-parameter', 'send', 'priority-exchange', 'calc-modifier', 'detail-widget'],
                        'roles' => ['admin', 'master'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['molder'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['update-task-parameter', 'calc-modifier', 'stove-break'],
                        'roles' => ['smelter', 'controller'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');

        $data = [];

        foreach (Complexes::find()->all() as $complex) {

            $searchModel = new PlannedTasksSearchModel();
            $dataProvider = $searchModel->search($date, $complex->id);

            $isSend = PlannedTask::find()
                ->select(['isSend'])
                ->where(['complex_id' => $complex->id, 'date' => $date])
                ->scalar();

            $data[$complex->id] = [
                'id' => $complex->id,
                'name' => $complex->name,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'isSend' => $isSend,
            ];
        }


        $this->view->params['breadcrumbs'] = [
            "#" => "Плановое задание на $date"
        ];

        return $this->render('index', ['complexes' => $data, 'date' => $date]);
    }

    public function actionCreate()
    {

        $model = new PlannedTask();

        if ($complex_id = Yii::$app->request->get('complex_id')) {
            $model->complex_id = $complex_id;
        }

        if ($date = Yii::$app->request->get('date')) {
            $model->date = $date;
        }

        if ($model->load(Yii::$app->request->post())) {

            $model->creator_id = Yii::$app->user->id;

            $priority = 1 + PlannedTask::find()
                    ->select(['priority'])
                    ->where(['complex_id' => $complex_id])
                    ->andWhere(['date' => $date])
                    ->orderBy(['priority' => SORT_DESC])
                    ->scalar();

            $model->count_bush = 1;

            $model->priority = $priority;
            $model->validate();


            if ($model->validate() && $model->save()) {

                $details = Yii::$app->request->post('details');

                if(is_array($details)) {
                    PlannedTaskDetail::create($details, $model);
                }

                Logs::write($model, Logs::ACTION_TASK_CREATE);
                return $this->redirect(['index', 'complex_id' => $complex_id, 'date' => $date]);
            }
        }


        $this->view->params['breadcrumbs'] = [
            "/master/index?complex_id=$complex_id&date=$date" => "Плановое задание на $date (комплекс $complex_id)",
            '#' => 'Создание задачи'
        ];

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);


        if ($model->load(Yii::$app->request->post())) {

            if ($model->validate() && $model->save()) {

                $details = Yii::$app->request->post('details');

                if(is_array($details)) {
                    PlannedTaskDetail::create($details, $model);
                }

                Logs::write($model, Logs::ACTION_TASK_UPDATE);
                return $this->redirect(['index', 'complex_id' => $model->complex_id, 'date' => $model->date]);
            }

            return $this->redirect(['index', 'complex_id' => $model->complex_id, 'date' => $model->date]);
        }

        $this->view->params['breadcrumbs'] = [
            "/master/index?complex_id=$model->complex_id&date=$model->date" => "Плановое задание на $model->date (комплекс $model->complex_id)",
            '#' => 'Редактирование задачи'
        ];

        return $this->render('update', [
            'model' => $model,
            'details' => PlannedTaskDetail::find()->with('detail')
                ->where(['task_id' => $model->id])
                ->all()
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Logs::write($model, Logs::ACTION_TASK_DELETE);
        return $this->redirect(['index']);
    }

    protected function findModel($id): PlannedTask
    {
        if (($model = PlannedTask::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested resource does not exist.');
    }

    public function actionSend()
    {

        $date = Yii::$app->request->get('date');
        $complex_id = Yii::$app->request->get('complex_id');

        $model = new Plan();
        $model->complex_id = $complex_id;
        $model->date = $date;
        $model->save();

        PlannedTask::updateAll(
            [
                'isSend' => true,
                'plan_id' => $model->id,
                //'status' => PlannedTask::SENT
            ],
            [
                'complex_id' => $complex_id,
                'date' => $date
            ]);

        Logs::write($model, Logs::ACTION_PLAN_SEND);

        return $this->redirect(['index', 'complex_id' => $complex_id, 'date' => $date]);
    }

    public function actionPriorityExchange()
    {

        $post = Yii::$app->request->post();

        $currentTask = PlannedTask::find()->where(['id' => $post['current_id']])->one();
        $neighbourTask = PlannedTask::find()->where(['id' => $post['neighbour_id']])->one();

        Logs::write($currentTask, Logs::ACTION_TASK_PRIORITY_CHANGE);
        Logs::write($neighbourTask, Logs::ACTION_TASK_PRIORITY_CHANGE);

        if ($currentTask['complex_id'] != $neighbourTask['complex_id']) {
            return false;
        }

        $currentPriority = $currentTask->priority;

        $currentTask->priority = $neighbourTask->priority;
        $neighbourTask->priority = $currentPriority;

        $currentTask->save();
        $neighbourTask->save();

    }

    public function actionUpdateTaskParameter()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        if (in_array($post['parameter'], ['material_id', 'detail_id', 'count_bush', 'loading_fact', 'temperature', 'stoves_id'])) {
            $currentTask = PlannedTask::find()->where(['id' => $post['id']])->one();
            $currentTask->{$post['parameter']} = $post['value'];
            $currentTask->save();

            Logs::write($currentTask, Logs::ACTION_TASK_UPDATE);

            return $currentTask;
        }

        return false;

    }

    public function actionStoveBreak()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        //if ($post['val'] == 'true') {
        $stove = Stoves::find()->where(['id' => $post['id']])->one();
        Logs::write($stove, Logs::ACTION_STOVE_BREAK);
        return ['success' => true];
        //} else {
        //    return ['success' => false];
        //}

    }

    public function actionDetailWidget()
    {
        $post = Yii::$app->request->post();
        $detail = Details::find()->where(['id' => $post['id']])->one();
        return $this->renderPartial('detail-widget', [
            'detail' => $detail
        ]);
    }


}