<?php

namespace backend\controllers;

use backend\models\db\Complexes;
use backend\models\db\Details;
use backend\models\db\Logs;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use backend\models\db\PlannedTasksUsers;
use backend\models\search\PlannedTasksDetailsSearchModel;
use backend\models\search\PlannedTasksSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class MasterController extends SiteController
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
                        'actions' => [
                            'index', 'update', 'create', 'delete', 'view',
                            'update-task-parameter', 'change-status',
                            'priority-exchange', 'calc-modifier',
                            'detail-widget',
                            'save', 'send-molding',

                            'create-detail', 'update-detail', 'delete-detail', 'index-check',
                        ],
                        'roles' => ['admin', 'master'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->view->params['container_class'] = 'container-fluid';

        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');

        $startDate = Yii::$app->request->get('startDate', date('Y-m-d', strtotime('-3 days')));
        $endDate = Yii::$app->request->get('endDate', date('Y-m-d'));

        $data = [];

        foreach (Complexes::find()->all() as $complex) {

            $searchModel = new PlannedTasksSearchModel();
            $dataProvider = $searchModel->search($startDate, $endDate, $complex->id);

            $data[$complex->id] = [
                'id' => $complex->id,
                'name' => $complex->name,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ];
        }

        $this->view->params['breadcrumbs'] = [
            "#" => "Плановое задание на $startDate "
        ];

        return $this->render('index', [
            'complexes' => $data,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function actionIndexCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();


        $current_task_list = $post['task_list'] ?? [];

        $actual_task_list = (new PlannedTasksSearchModel())->search(
            $post['startDate'],
            $post['endDate'],
            $post['complex_id']
        )->getModels();

        foreach ($actual_task_list as $task) {

            if (!isset($current_task_list[$task->id])) {
                return ['updated' => true, 'caption' => 'Добавлена новая задача'];
            }

            if ($current_task_list[$task->id]['status'] != $task->status) {
                return ['updated' => true, 'caption' => 'Обновился статус плавки у задачи'];
            }

            if ($current_task_list[$task->id]['status_molding'] != $task->status_molding) {
                return ['updated' => true, 'caption' => 'Обновился статус формовки у задачи'];
            }

            if ($current_task_list[$task->id]['min_weight'] != $task->min_weight) {
                return ['updated' => true, 'caption' => 'Обновились детали'];
            }
        }

        return ['updated' => false];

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

            $priority = 1 + PlannedTask::find()
                    ->select(['priority'])
                    ->where(['complex_id' => $complex_id])
                    ->andWhere(['date' => $date])
                    ->orderBy(['priority' => SORT_DESC])
                    ->scalar();

            $model->priority = $priority;
            $model->master_id = Yii::$app->user->id;
            $model->dateTime = $model->date;
            $model->date = Yii::$app->formatter->asDate($model->dateTime, 'php:Y-m-d');


            if ($model->validate() && $model->save()) {
                if($model->fillers){
                    foreach ($model->fillers as $filler) {
                        $modelTaskUser = new PlannedTasksUsers();
                        $modelTaskUser->task_id = $model->id;
                        $modelTaskUser->user_id = $filler;
                        $modelTaskUser->role = 'filler';
                        $modelTaskUser->save();
                    }
                }

                Logs::write($model, Logs::ACTION_TASK_CREATE);
                return $this->redirect(['index', 'complex_id' => $complex_id, 'date' => $model->date]);
            }
        }

        $this->view->params['breadcrumbs'] = [
            "/master/index?complex_id=$complex_id&date=$date" => "Плановое задание на $date (комплекс $complex_id)",
            '#' => 'Создание задачи'
        ];

        return $this->render('create', [
            'model' => $model,
            'backLink' => "/master/index?complex_id=$model->complex_id&date=$model->date"
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {

            if (!Yii::$app->user->can('admin')) {

                /*if(PlannedTask::isEndStatus($model->status)){
                    Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                    return $this->render('update', [
                        'model' => $model,
                        'backLink' => "/master/index?complex_id=$model->complex_id&date=$model->date"
                    ]);
                }*/

                /*
                if ($model->status != PlannedTask::CREATED) {
                    Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                    return $this->render('update', [
                        'model' => $model,
                        'backLink' => "/master/index?complex_id=$model->complex_id&date=$model->date"
                    ]);
                }
                */
            }


            $model->dateTime = $model->date;
            $model->date = Yii::$app->formatter->asDate($model->dateTime, 'php:Y-m-d');


            if ($model->validate() && $model->save()) {
                if($model->fillers){
                    PlannedTasksUsers::deleteAll(['task_id' => $model->id]);
                    foreach ($model->fillers as $filler) {
                        $modelTaskUser = new PlannedTasksUsers();
                        $modelTaskUser->task_id = $model->id;
                        $modelTaskUser->user_id = $filler;
                        $modelTaskUser->role = 'filler';
                        $modelTaskUser->save();
                    }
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
            'backLink' => "/master/index?complex_id=$model->complex_id&date=$model->date"

        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {

            if (PlannedTask::isEndStatus($model)) {
                Yii::$app->session->setFlash('error', 'Удаление невозможно');
                return $this->redirect(['master/index']);
            }
        }

        $model->is_deleted = 1;
        $model->save();
        Logs::write($model, Logs::ACTION_TASK_DELETE);
        return $this->redirect(['index']);
    }

    protected function findModel($id): PlannedTask
    {
        if (($model = PlannedTask::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Не найдено.');
    }

    public function actionChangeStatus()
    {

        $id = Yii::$app->request->get('id');
        $status = Yii::$app->request->get('status');

        $task = $this->findModel($id);

        if (PlannedTaskDetail::find()->where(['task_id' => $id])->count() == 0) {
            Yii::$app->session->setFlash('error', 'В задаче отсутствуют кусты!');
            return $this->redirect(['master/index']);
        }

        if ($status == PlannedTask::SENT_TO_WORK and $task->status == PlannedTask::SENT_TO_WORK) {
            Yii::$app->session->setFlash('error', 'Задача уже отправлена.');
            return $this->redirect(['master/index']);
        }

        PlannedTask::updateAll(
            [
                'status' => $status,
                'status_molding' => PlannedTask::SENT_FOR_MOLDING
            ],
            [
                'id' => $id,
            ]);

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $status);
        Logs::write($task, $action);

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . PlannedTask::SENT_FOR_MOLDING);
        Logs::write($task, $action);


        return $this->redirect(['master/index']);
    }

    public function actionSendMolding()
    {
        $id = Yii::$app->request->get('id');
        $status = Yii::$app->request->get('status');
        $model = $this->findModel($id);
        $model->status = $status;
        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $status);
        Logs::write($model, $action);

        return $this->redirect('/master');
        //return $this->redirect('/master/update/'. $id);
    }

    /*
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
    */

    public function actionPriorityExchange()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $id = Yii::$app->request->post('current_id');
        $direction = Yii::$app->request->post('direction');
        $startDate = Yii::$app->request->post('startDate');
        $endDate = Yii::$app->request->post('endDate');

        $task = PlannedTask::findOne($id);
        if (!$task) {
            return ['success' => false, 'message' => 'Задача не найдена'];
        }





        // priority update checker
        foreach (PlannedTask::find()->where(['complex_id' => $task->complex_id])->andWhere(['between', 'dateTime', "$startDate 00:00:00", "$endDate 23:59:59"])->all() as $i => $ct) {
            if ($ct->priority == 1) {
                $ct->priority = $ct->id;
                $ct->save(false);
            }
        }




        $tasks = PlannedTask::find()
            ->where(['complex_id' => $task->complex_id])
            ->andWhere(['between', 'dateTime', "$startDate 00:00:00", "$endDate 23:59:59"])
            ->orderBy(['priority' => SORT_ASC, 'id' => SORT_ASC])
            ->all();



        $index = null;
        foreach ($tasks as $i => $t) {
            if ($t->id == $task->id) {
                $index = $i;
                break;
            }
        }

        if ($index === null) {
            return ['success' => false, 'message' => 'Задача не найдена в выборке'];
        }

        switch ($direction) {
            case 'down':
                if ($index > 0) {
                    $prev = $tasks[$index - 1];
                    $this->swapPriority($task, $prev);
                }
                break;
            case 'up':
                if ($index < count($tasks) - 1) {
                    $next = $tasks[$index + 1];
                    $this->swapPriority($task, $next);
                }
                break;
            case 'bottom':
                $minPriority = $tasks[0]->priority;
                foreach ($tasks as $i => $t) {
                    if ($t->id == $task->id) {
                        $t->priority = $minPriority;
                    } else if ($i < $index) {
                        $t->priority += 1;
                    }
                    $t->save(false);
                }
                break;
            case 'top':
                $maxPriority = $tasks[count($tasks) - 1]->priority;
                foreach ($tasks as $i => $t) {
                    if ($t->id == $task->id) {
                        $t->priority = $maxPriority;
                    } else if ($i > $index) {
                        $t->priority -= 1;
                    }
                    $t->save(false);
                }
                break;
        }

        return ['success' => true];
    }

    private function swapPriority($a, $b)
    {
        $temp = $a->priority;
        $a->priority = $b->priority;
        $b->priority = $temp;

        $a->save(false);
        $b->save(false);
    }

    public function actionDetailWidget()
    {

        $post = Yii::$app->request->post();
        $detail = Details::find()->where(['id' => $post['id']])->one();
        return $this->renderPartial('detail-widget', [
            'detail' => $detail
        ]);
    }

    public function actionSave($id)
    {
        $detail = Yii::$app->request->post('PlannedTask');

        if ($detail) {
            foreach ($detail as $item) {
                $model = new PlannedTaskDetail();
                $model->task_id = $id;
                $model->detail_id = $item;
                $model->number_bush = null;
                $model->save();

                Logs::write($model, Logs::ACTION_DETAIL_CREATE);
            }
        }


        return $this->redirect(['update', 'id' => $id]);

    }

    public function actionView(int $task_id)
    {

        $task = PlannedTask::findOne($task_id);

        $backLink = "/master/index?date=" . $task->date . "&complex_id=" . $task->complex_id . "";

        $this->view->params['breadcrumbs'] = [
            $backLink => "Плановые задания",
            '#' => 'Создание плавки'
        ];

        $searchModel = new PlannedTasksDetailsSearchModel();
        $dataProvider = $searchModel->search($task_id);

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'task_id' => $task_id,
            'backLink' => $backLink,
            'task' => $task
        ]);

    }

    public function actionCreateDetail()
    {

        $task_id = Yii::$app->request->get('task_id');
        $task = PlannedTask::findOne($task_id);

        if(!Yii::$app->user->can('admin')){
            if (PlannedTask::isEndStatus($task)){
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/master/view/?task_id=' . $task_id]);
            }
        }

        $backLink = '/master/view/?task_id=' . $task_id;
        $this->view->params['breadcrumbs'] = [
            "/master/index?date=" . $task->date . "&complex_id=" . $task->complex_id . "" => "Плановые задания",
            $backLink => 'Создание плавки',
            '#' => 'Добавление детали'
        ];

        $task_id = Yii::$app->request->get('task_id');
        $model = new PlannedTaskDetail();
        $model->scenario = PlannedTaskDetail::SCENARIO_MASTER;

        if ($model->load(Yii::$app->request->post())) {
            $number = (int)Yii::$app->request->post('PlannedTaskDetail')['number_details'] ?? 1;
            for ($i = 0; $i < $number; $i++) {
                $newModel = new PlannedTaskDetail();
                $newModel->scenario = PlannedTaskDetail::SCENARIO_MASTER;
                $newModel->task_id = $task_id;
                $newModel->detail_id = $model->detail_id;

                if (!$newModel->save()) {
                    Yii::$app->session->setFlash('error', 'Сохранены не все кусты (Превышен вес или кол-во).');
                    return $this->redirect(['/master/view/?task_id=' . $task_id]);

                }
                Logs::write($newModel, Logs::ACTION_DETAIL_CREATE);
            }

            Yii::$app->session->setFlash('success', 'Детали успешно добавлены.');
            return $this->redirect(['/master/view/?task_id=' . $task_id]);

        }
        return $this->render('detail/create', [
            'id' => $task_id,
            'model' => $model,
            'backLink' => $backLink
        ]);
    }

    public function actionUpdateDetail()
    {

        $task_id = Yii::$app->request->get('task_id');
        $id = Yii::$app->request->get('id');


        $task = PlannedTask::findOne($task_id);
        $backLink = '/master/view/?task_id=' . $task_id;

        $this->view->params['breadcrumbs'] = [
            "/master/index?date=" . $task->date . "&complex_id=" . $task->complex_id . "" => "Плановые задания",
            $backLink => 'Создание плавки',
            '#' => 'Добавление детали'
        ];


        $model = $this->findDetailModel($id);
        if ($model->load(Yii::$app->request->post())) {
            if ($model->validate() && $model->save()) {
                Logs::write($model, Logs::ACTION_DETAIL_UPDATE);
                Yii::$app->session->setFlash('success', 'Деталь успешно обновлена.');
                return $this->redirect(['/master/view/?task_id=' . $task_id]);
            }
        }

        return $this->render('detail/update', [
            'model' => $model,
            'backLink' => $backLink
        ]);
    }

    public function actionDeleteDetail()
    {
        $id = Yii::$app->request->get('id');
        $model = PlannedTaskDetail::findOne($id);

        if (!$model) {
            Yii::$app->session->setFlash('error', 'Запись не найдена.');
            return $this->redirect(['/master/view', 'task_id' => $model->task_id]);
        }

        $task = PlannedTask::find()->where(['id' => $model->task_id])->one();
        if ($task->status == PlannedTask::SENT_FOR_MOLDING) {
            Yii::$app->session->setFlash('error', 'Задача отправлена, удаление невозможно!');
            return $this->redirect(['/master/view', 'task_id' => $model->task_id]);
        }

        $model->delete();
        Logs::write($model, Logs::ACTION_DETAIL_DELETE);

        Yii::$app->session->setFlash('success', 'Деталь успешно помечена как удаленная.');
        return $this->redirect(['/master/view', 'task_id' => $model->task_id]);
    }


    /**
     * @throws NotFoundHttpException
     */
    protected function findDetailModel($id): PlannedTaskDetail
    {
        if (($model = PlannedTaskDetail::findOne($id)) !== null) {
            $model->scenario = PlannedTaskDetail::SCENARIO_MASTER;
            return $model;
        }
        throw new NotFoundHttpException('Не найдено.');
    }

}