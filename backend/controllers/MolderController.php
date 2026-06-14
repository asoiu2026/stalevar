<?php
// для формовщика
namespace backend\controllers;

use backend\models\db\Flasks;
use backend\models\db\Logs;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use backend\models\search\FlasksSearchModel;
use backend\models\search\LabSearchModel;
use backend\models\search\MolderSearchModel;
use backend\models\search\PlannedTasksDetailsSearchModel;
use Yii;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class MolderController extends SiteController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor', 'save-detail-flasks', 'update'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete', 'save-detail-flasks', 'update'],
                        'roles' => ['admin', 'molder'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $this->view->params['container_class'] = 'container-fluid container-contrast';

        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');

        $searchModel = new MolderSearchModel();
        $dataProvider = $searchModel->search(null, $date);

        $this->view->params['breadcrumbs'] = [
            "#" => 'Задачи формовщика'
        ];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'date' => $date,
        ]);
    }

    public function actionIndexCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $current_task_list = $post['task_list'] ?? [];

        $actual_task_list = (new MolderSearchModel())->search(null, $post['date'])->getModels();

        foreach ($actual_task_list as $task) {

            if (!isset($current_task_list[$task->id])) {
                return ['updated' => true, 'caption' => 'Добавлена новая задача'];
            }

            if ($current_task_list[$task->id]['status_id'] != $task->status_molding) {
                return ['updated' => true, 'caption' => 'Обновился статус у задачи'];
            }
        }

        return ['updated' => false];

    }

    public function actionView($id)
    {
        $this->view->params['breadcrumbs'] = [
            "/molder" => 'Формовка',
            "#" => 'Задание на плавку'
        ];

        $id = Yii::$app->request->get('id', null);

        $task = PlannedTask::find()->where(['id' => $id])->one();

        $searchModel = new PlannedTasksDetailsSearchModel();
        $dataProvider = $searchModel->search($id);

        $flasksSearchModel = new FlasksSearchModel();
        $dataProviderFlasks = $flasksSearchModel->search(Yii::$app->request->queryParams);

        return $this->render('view', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'task' => $task,
            'flasksSearchModel' => $flasksSearchModel,
            'dataProviderFlasks' => $dataProviderFlasks,
        ]);

    }

    protected function findModel($id): PlannedTask
    {
        if (($model = PlannedTask::find()
                ->with(['stoves', 'details'])
                ->where(['id' => $id])->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested resource does not exist.');
    }


    public function actionChangeStatus($id, $status)
    {
        $model = $this->findModel($id);

        if($model->status == PlannedTask::FORMING_END){
            Yii::$app->session->setFlash('error', 'Формовка окончена');
            return $this->redirect(['/molder/view/' . $id . '?tab=details']);
        }

        if (!Yii::$app->user->can('admin')) {

            if(PlannedTask::isEndStatus($model)){
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/molder/view/' . $model->id . '?tab=details']);
            }

            if ($model->status_molding != PlannedTask::FORMING_PROGRESS) {
                if (in_array($status, [PlannedTask::FAIL_AFL, PlannedTask::FORMING_END])) {
                    Yii::$app->session->setFlash('error', 'Изменение статуса невозможно');
                    return $this->redirect(['/molder/view/' . $id . '?tab=details']);
                }
            }

            if ($status == PlannedTask::FORMING_END) {
                if (PlannedTaskDetail::find()
                    ->where(['task_id' => $id])
                    ->andWhere(['or', ['flask_id' => null], ['number_bush' => null]])
                    ->exists()
                ) {
                    Yii::$app->session->setFlash('error', 'Есть кусты незаформованные в опоке или с не присвоенным номером');
                    return $this->redirect(['/molder/view/' . $id . '?tab=details']);
                }
            }
        }

        if ($status == PlannedTask::FAIL_AFL) {
            $model->status = $status;
        }


        if ($status == PlannedTask::FORMING_PROGRESS) {
            $model->molder_id = Yii::$app->user->id;
        }

        $model->status_molding = $status;
        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $status);
        Logs::write($model, $action);

        if($status == PlannedTask::FORMING_END){
            return $this->redirect(['/molder']);
        }

        return $this->redirect(['molder/view/' . $id]);
    }

    public function actionSavedetail($id)
    {

        $details = Yii::$app->request->post('details'); // id в PlannedTaskDetail
        $flasks = Yii::$app->request->post('flask');
        $number_bush = Yii::$app->request->post('number_bush');

        if ($details) {
            foreach ($details as $key => $detail) {
                if ($flasks[$key] == 0) {
                    continue;
                }

                PlannedTaskDetail::updateAll([
                    'flask_id' => $flasks[$key],
                    'number_bush' => $number_bush[$key] ?? ''

                ],
                    ['id' => $detail,]
                );


            }
        }

        return $this->redirect(['molder/view/' . $id]);

    }

    public function actionUpdateDetail()
    {

        $task_id = Yii::$app->request->get('task_id');
        $id = Yii::$app->request->get('id');

        $backLink = '/molder/view/' . $task_id;

        $this->view->params['breadcrumbs'] = [
            "/molder/index" => "Формовка",
            $backLink => 'Задание на плавку',
            '#' => 'Редактирование детали'
        ];

        $model = $this->findDetailModel($id);
        $task = PlannedTask::find()->where(['id' => $task_id])->one();

        if (!Yii::$app->user->can('admin')) {
            if(PlannedTask::isEndStatus($task)){
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/molder/view/' . $task->id . '?tab=details']);
            }

            if (!in_array($task->status_molding, [PlannedTask::FORMING_PROGRESS])) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено!');
                return $this->redirect(['molder/view/' . $task_id]);
            }
        }



        if ($model->load(Yii::$app->request->post())) {
            if ($model->status != Flasks::STATUS_SUCCESS) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено!');
                return $this->redirect(['molder/view/' . $task_id]);
            }


            $flask = Flasks::find()->where(['id' => $model->flask_id])->one();
            if (!$flask) {
                Yii::$app->session->setFlash('error', 'Такой опоки не существует');
                return $this->redirect(['/molder/view/' . $task_id]);
            }
            // 23й пункт - Меняем статус детали на статус опоки
            $model->status = $flask->status;

            if ($model->validate() && $model->save()) {
                Logs::write($model, Logs::ACTION_DETAIL_FLASK_UPDATE);
                Yii::$app->session->setFlash('success', 'Деталь успешно обновлена.');
                return $this->redirect(['/molder/view/' . $task_id]);
            }
        }

        return $this->render('detail/update', [
            'model' => $model,
            'backLink' => $backLink
        ]);
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function findDetailModel($id): PlannedTaskDetail
    {
        if (($model = PlannedTaskDetail::findOne($id)) !== null) {
            $model->scenario = PlannedTaskDetail::SCENARIO_MOLDER;
            return $model;
        }
        throw new NotFoundHttpException('Не найдено.');
    }

    /**
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionUpdateFlask($id)
    {

        if (($model = Flasks::findOne($id)) == null) {
            throw new NotFoundHttpException(Yii::t('common', 'Не найдено.'));
        }

        $task_id = Yii::$app->request->get('task_id');

        $task = PlannedTask::find()->where(['id' => $task_id])->one();
        if (!in_array($task->status_molding, [PlannedTask::FORMING_PROGRESS])) {
            Yii::$app->session->setFlash('error', 'Редактирование запрещено!');
            return $this->redirect(['molder/view/' . $task_id]);
        }

        $backLink = '/molder/view/' . $task_id . '?tab=flasks';

        $this->view->params['breadcrumbs'] = [
            "/molder/index" => "Формовка",
            $backLink => 'Задание на плавку',
            '#' => 'Редактирование опоки'
        ];

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            PlannedTaskDetail::updateAll([
                'status' => $model->status
            ], [
                'task_id' => $task_id,
                'flask_id' => $id
            ]);

            Logs::write($model, Logs::ACTION_FLASK_UPDATE);
            return $this->redirect(['/molder/view/' . $task_id . '?tab=flasks']);
        }


        return $this->render('views/flask-update', [
            'model' => $model,
            'backLink' => $backLink
        ]);
    }

    public function actionUpdateEvent()
    {

        $id = Yii::$app->request->get('id') ?? null;
        $task = PlannedTask::find()->where(['id' => $id])->one();

        if (!$task) {
            throw new NotFoundHttpException('Не найдено.');
        }

        if (!Yii::$app->user->can('admin')) {

            if (PlannedTask::isEndStatus($task)) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/molder/view/' . $task->id . '?tab=details']);
            }

            if ($task->status_molding != PlannedTask::FORMING_PROGRESS) {
                Yii::$app->session->setFlash('error', 'Изменение запрещено');
                return $this->redirect('/molder/view/' . $task->id . '?tab=details');
            }
        }

        $task->event_id = (int)Yii::$app->request->post('PlannedTask')['event_id'];

        if ($task->save()) {
            Yii::$app->session->setFlash('success', 'Событие обновлено');
        } else {
            Yii::$app->session->setFlash('error', 'Выберите событие');
        }

        return $this->redirect('/molder/view/' . $task->id . '?tab=details');
    }

}