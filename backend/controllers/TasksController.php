<?php
// для плавильщика
namespace backend\controllers;

use backend\helpers\ModificatorHelper;
use backend\models\db\Complexes;
use backend\models\db\Files;
use backend\models\db\Flasks;
use backend\models\db\Logs;
use backend\models\db\Materials;
use backend\models\db\ModifierMaterial;
use backend\models\db\Modifiers;
use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskAudio;
use backend\models\db\PlannedTaskDetail;
use backend\models\db\PlannedTaskModifier;
use backend\models\db\Samples;
use backend\models\db\Stoves;
use backend\models\search\TasksSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;


class TasksController extends SiteController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor', 'audio'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete', 'audio', 'update-task-parameter'],
                        'roles' => ['admin', 'smelter'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (in_array($action->id, ['audio', 'savemod'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $this->view->params['container_class'] = 'container-fluid';

        $this->view->params['breadcrumbs'] = [
            "#" => 'Мои задачи'
        ];

        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');

        $data = [];
        foreach (Complexes::find()->all() as $complex) {

            $searchModel = new TasksSearchModel();
            $dataProvider = $searchModel->search($date, $complex->id);

            $data[$complex->id] = [
                'id' => $complex->id,
                'name' => $complex->name,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ];

        }


        return $this->render('index', [
            //'searchModel' => $searchModel,
            //'dataProvider' => $dataProvider,
            'complexes' => $data,
            'date' => $date
        ]);
    }

    public function actionIndexCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $current_task_list = $post['task_list'] ?? [];

        $actual_task_list = (new TasksSearchModel())->search($post['date'], $post['complex_id'])->getModels();

        foreach ($actual_task_list as $task) {

            if (!isset($current_task_list[$task->id])) {
                return ['updated' => true, 'caption' => 'Добавлена новая задача'];
            }

            if ($current_task_list[$task->id]['status'] != $task->status) {
                return ['updated' => true, 'caption' => 'Обновился статус у задачи'];
            }

            if ($current_task_list[$task->id]['status_molding'] != $task->status_molding) {
                return ['updated' => true, 'caption' => 'Обновился статус формовки у задачи'];
            }
        }

        return ['updated' => false];

    }

    public function actionIndexBack()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'Мои задачи'
        ];

        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');
        $data = [];

        foreach (Complexes::find()->all() as $complex) {

            $searchModel = new TasksSearchModel();
            $dataProvider = $searchModel->search(null, $complex->id);

            $data[$complex->id] = [
                'id' => $complex->id,
                'name' => $complex->name,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ];
        }

        //print_r($data);
        //exit;


        return $this->render('index', ['complexes' => $data, 'date' => $date]);
    }

    public function actionView($id)
    {

        $this->view->params['breadcrumbs'] = [
            "/tasks" => 'Мои задачи',
            "#" => 'Карта плавки'
        ];

        $this->view->params['container_class'] = 'container-fluid container-contrast';

        $model = $this->findModel($id);
        $audioFiles = PlannedTaskAudio::find()->where(['task_id' => $id])->all();
        $stoves = Stoves::find()->where(['complex_id' => $model->complex_id])->all();
        $material = Materials::find()->where(['id' => $model->material_id])->one();

        $modifiers = [];

        $sampleRecord = Samples::find()
            ->where(['task_id' => $id])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        $modifiers = PlannedTaskModifier::find()->where(['task_id' => $id])->orderBy('id')->asArray()->all();

        return $this->render('view', [
            'model' => $model,
            'id' => $id,
            'stoves' => $stoves,
            'material' => $material,
            'audioFiles' => $audioFiles,
            'modifiers' => $modifiers,
            'sampleRecord' => $sampleRecord,
        ]);

    }

    public function actionSavemod($id)
    {

        $data = Yii::$app->request->post();

        $sample_id = $data['sample_id'];

        $sample = Samples::findOne($sample_id);
        $sample->widget_cache = $data['widget_cache'];
        $sample->save();

        PlannedTaskModifier::deleteAll(['sample_id' => $sample_id]);

        if (isset($data['modifier_parameters'])) {

            foreach ($data['modifier_parameters'] as $step => $modifier_data) {

                $m = new PlannedTaskModifier();
                $m->chemical_element_id = $modifier_data['chemical_element_id'];
                $m->task_id = $modifier_data['task_id'];
                $m->sample_id = $sample_id;
                $m->modifier_id = $modifier_data['modifier_id'];
                $m->mass_modifier = $modifier_data['modifier_mass'];
                $m->mass_material = $modifier_data['material_mass'];
                $m->data = json_decode($modifier_data['data']);
                $m->step = $step;

                if ($m->save()) {
                    PlannedTask::updateAll(['status' => PlannedTask::IN_PROGRESS], ['id' => $m->task_id]);
                    Logs::write($m, Logs::ACTION_MODIFIER_CALCULATED);
                }

            }

        }

        return $this->redirect(['tasks/view/' . $id . '?tab_name=block-2']);

    }

    protected function findModel($id): PlannedTask
    {
        if (($model = PlannedTask::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested resource does not exist.');
    }

    public function actionUpdate($id)
    {

        $this->view->params['breadcrumbs'] = [
            "/tasks" => 'Мои задачи',
            "#" => 'Карта плавки'
        ];

        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {
            if (PlannedTask::isEndStatus($model)) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/tasks/view/' . $model->id]);
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_TASK_UPDATE);
            return $this->redirect(['tasks/view/' . $id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionAudio()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $uploadDir = getcwd() . "/uploads/audio";
        $newFileName = date('Ymd-His') . "_" . rand(100, 999) . ".mp3";

        if (isset($_FILES['mediaBlob'])) {
            $content = file_get_contents($_FILES['mediaBlob']['tmp_name']);
        } else {
            return ['success' => false];
        }

        $fh = fopen($uploadDir . '/' . $newFileName, 'w') or die("can't open file");
        fwrite($fh, $content);
        fclose($fh);

        $file = new Files();
        $file->name = $newFileName;
        $file->type = Files::TYPE_AUDIO;
        $file->save();

        $pta = new PlannedTaskAudio();
        $pta->task_id = Yii::$app->request->get('task_id');
        $pta->file_id = $file->id;
        $pta->save();

        Logs::write($pta, Logs::ACTION_AUDIO_SAVE);

        return ['success' => true, 'data' => ['mediaBlob' => base64_encode($content), 'fileUrl' => '']];

    }

    public static function countPredict($post)
    {

        list($material_norm, $chemicalElements, $material_norm_list, $material_fact, $modifier_data, $material_mass, $loss_of_material) = ModificatorHelper::prepareData($post);

        if ($post['step'] == 0) {
            $material_mass = $material_mass * ( (100 - $loss_of_material) / (100) );
        }

        $modificator = new ModificatorHelper();

        $modificator->prepareData($post);

        $modificator->set("material_norm", $material_norm_list);
        $modificator->set("material_fact", $material_fact);
        $modificator->set("loss_of_material", $loss_of_material);
        $modificator->set("modifier", $modifier_data);
        $modificator->set("material_mass", $material_mass);
        $modificator->set("modifier_method", "average");
        $modificator->set("target_method", "mean");
        $modificator->set("element_to_control", ArrayHelper::map($chemicalElements, 'id', 'name')[$post['chemicalElement_id']]);

        $prediction = $modificator->calculate();

        return [$prediction, $chemicalElements, $material_norm, $material_mass];

    }

    public function actionPrepareModifierList()
    {

        $post = Yii::$app->request->post();

        $modelTask = PlannedTask::find()->where(['id' => $post['task_id']])->one();

        $suitableModifiers = ModifierMaterial::find()->select(['modifier_id'])->where(['material_id' => $modelTask->material_id])->column();

        $modifiers = [];

        foreach ($suitableModifiers as $suitable_modifier_id) {
            $post['modifier_id'] = $suitable_modifier_id;
            list($prediction, $chemicalElements, $material_norm, $material_mass) = self::countPredict($post);
            if ($prediction['success']) {
                $modifiers[] = Modifiers::find()->where(['id' => $suitable_modifier_id])->asArray()->one();
            }
        }

        return $this->renderPartial('@app/widgets/views/modifiers_widgets/modifier-list', [
            'modifiers' => $modifiers,
            'step' => $post['step'],
            'chemical_element_id' => $post['chemicalElement_id'],
            'sample_id' => $post['sample_id'],
            'mass' => $post['mass'],
        ]);

    }

    public function actionCalcModifier()
    {

        $post = Yii::$app->request->post();

        list($prediction, $chemicalElements, $material_norm, $material_mass)  = self::countPredict($post);

        $total_mass = $prediction['data']['modifier_mass'] + $material_mass;

        $step = $post['step'] + 1;

        return $this->renderPartial('@app/widgets/views/modifiers_widgets/modifier-line', [ //'modificator_table', [
            'prediction' => $prediction,
            'chemicalElements' => $chemicalElements,
            'modifier' => Modifiers::find()->where(['id' => $post['modifier_id']])->one(),
            'material_norm' => $material_norm,

            'block_title' => 'Прогноз после применения модификатора (' . $step . ')',
            'allModels' => $material_norm,
            'step' => $step,
            'task_id' => $post['task_id'],
            'modifier_mass' => $prediction['data']['modifier_mass'],
            'total_mass' => $total_mass,
            'chemical_element_id' => $post['chemicalElement_id']
        ]);

    }

    public function actionChangeStatusCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $task = PlannedTask::find()->where(['id' => $post['item_id']])->one();

        if ($task->status == $post['status_id']) {
            return ['updated' => false];
        } else {
            return [
                'updated' => true,
                'task_id' => $post['item_id'],
                'status_id' => $task->status,
                'page_status_caption' => PlannedTask::getStatuses((int)$post['status_id']),
                'page_status_style' => PlannedTask::getLabels((int)$post['status_id']),
                'actual_status_caption' => PlannedTask::getStatuses($task->status),
                'actual_status_style' => PlannedTask::getLabels($task->status)
            ];
        }

    }

    public function actionSampleCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $sample = Samples::find()->where(['task_id' => $post['item_id']])->orderBy(['id' => SORT_DESC])->one();

        if (!isset($sample->id)) {
            return ['updated' => false];
        }

        if ($sample->id == $post['sample_id']) {
            return ['updated' => false];
        } else {
            return ['updated' => true];
        }

    }

    public function actionDetailsCheck()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $post = Yii::$app->request->post();

        $details = PlannedTaskDetail::find()->select('id')->where(['task_id' => $post['item_id']])->column();

        if (array_diff($details, $post['details_ids'])) {
            return ['updated' => true];
        } else {
            return ['updated' => false];
        }

    }

    public function actionChangeStatus($id)
    {

        $status = Yii::$app->request->get('status');
        $model = $this->findModel($id);

        if($model->dateStart == null){
            $model->dateStart = date('Y-m-d H:i:s', time() + 3 * 3600);
        }

        if($model->stoves == null){
            Yii::$app->session->setFlash('error', 'Печь не выбрана!');
            return $this->redirect(['/tasks/view/' . $model->id]);
        }

        $model->status = $status;


        if ($status == PlannedTask::IN_PROGRESS and $model->loading_fact == null) {
            Yii::$app->session->setFlash('error', 'Факт загрузки не заполнен!');
            return $this->redirect(['tasks/view/' . $id]);
        }


        if (PlannedTask::isEndStatus($model)) {

            $date = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));
            $model->dateEnd = $date->format('Y-m-d H:i:s');
        }

        /*
        if ($status == PlannedTask::IN_PROGRESS) {
            $model->smelter_id = Yii::$app->user->identity->id;
        }*/


        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $status);
        Logs::write($model, $action);

        //$action = 'ACTION_TASK_STATUS_' . $status;
        //Logs::write($model, Logs::{$action});

        if(PlannedTask::isEndStatus($model)){
            return $this->redirect(['/tasks']);
        }

        return $this->redirect(['tasks/view/' . $id]);
    }

    public function actionDrainingInMolds($id)
    {

        // слив по изложницам

        $date = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));

        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {
            if (PlannedTask::isEndStatus($model)) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/tasks/view/' . $model->id]);
            }
        }

        $model->status = PlannedTask::DRAINING_IN_MOLDS;
        $model->dateEnd = $date->format('Y-m-d H:i:s');
        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . PlannedTask::DRAINING_IN_MOLDS);
        Logs::write($model, $action);

        // Создаём новую задачу и копируем атрибуты
        $task = new PlannedTask();
        foreach (array_keys($task->attributes) as $attribute) {
            if ($attribute === 'id') {
                continue;
            }
            $task->{$attribute} = $model->{$attribute};
        }
        $task->status = PlannedTask::IN_PROGRESS;
        $task->status_molding = PlannedTask::FORMING_PROGRESS;
        $task->mass_modifier = null;
        $task->loading_fact = null;
        $task->temperature = null;
        $task->dateEnd = null;
        $task->dateStart = $date->format('Y-m-d H:i:s');
        $task->is_duplicate = true;
        $task->stoves_id = null;

        if (!$task->save()) {
            throw new ServerErrorHttpException('Ошибка при создании новой задачи.');
        }

        Logs::write($task, Logs::ACTION_TASK_CLONED);

        // Получаем детали задачи
        $details = PlannedTaskDetail::find()->where(['task_id' => $model->id])->all();
        foreach ($details as $detail) {
            $detailModel = new PlannedTaskDetail();
            foreach (array_keys($detailModel->attributes) as $attribute) {
                if ($attribute === 'id') {
                    continue;
                }
                $detailModel->{$attribute} = $detail->{$attribute};
            }

            // Обновляем поля
            $detailModel->task_id = $task->id;
            $detailModel->status = Flasks::STATUS_SUCCESS;
            $detailModel->flask_id = null;
            $detailModel->number_bush = null;

            if (!$detailModel->save()) {
                throw new ServerErrorHttpException('Ошибка при сохранении деталей задачи.');
            }
        }


        Yii::$app->session->setFlash('success', 'Задача переведена в статус "Слив по изложницам". Плавка скопирована в новую!');
        return $this->redirect(['/tasks']);

    }

    public function actionStoveBreak()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $id = Yii::$app->request->post('id');

        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {
            if (PlannedTask::isEndStatus($model)) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/tasks/view/' . $model->id]);
            }
        }

        if ($model->status == PlannedTask::STOVE_ERROR) {
            Yii::$app->session->setFlash('error', 'Неисправность печи уже зафиксирована!');
            return $this->redirect(['/tasks']);
        }

        $model->status = PlannedTask::STOVE_ERROR;
        $date = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));
        $model->dateEnd = $date->format('Y-m-d H:i:s');
        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . PlannedTask::STOVE_ERROR);
        Logs::write($model, $action);

        // Создаём новую задачу и копируем атрибуты
        $task = new PlannedTask();
        foreach (array_keys($task->attributes) as $attribute) {
            if ($attribute === 'id') {
                continue;
            }
            $task->{$attribute} = $model->{$attribute};
        }
        $task->status = PlannedTask::IN_PROGRESS;
        $task->status_molding = PlannedTask::FORMING_PROGRESS;
        $task->mass_modifier = null;
        $task->loading_fact = null;
        $task->temperature = null;
        $task->stoves_id = null;
        $task->is_duplicate = true;

        if (!$task->save()) {
            throw new ServerErrorHttpException('Ошибка при создании новой задачи.');
        }

        Logs::write($task, Logs::ACTION_TASK_CLONED);

        // Получаем детали задачи
        $details = PlannedTaskDetail::find()->where(['task_id' => $model->id])->all();
        foreach ($details as $detail) {
            $detailModel = new PlannedTaskDetail();
            foreach (array_keys($detailModel->attributes) as $attribute) {
                if ($attribute === 'id') {
                    continue;
                }
                $detailModel->{$attribute} = $detail->{$attribute};
            }

            // Обновляем поля
            $detailModel->task_id = $task->id;
            $detailModel->status = Flasks::STATUS_SUCCESS;
            //$detailModel->flask_id = null;
            //$detailModel->number_bush = null;

            if (!$detailModel->save()) {
                throw new ServerErrorHttpException('Ошибка при сохранении деталей задачи.');
            }
        }

        Yii::$app->session->setFlash('success', 'Задача переведена в статус "Неисправность печи". Плавка скопирована в новую!');
        return $this->redirect(['/tasks']);

    }


    public function actionStoveSelect()
    {

        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $post = Yii::$app->request->post();

        $task = PlannedTask::find()->where(['id' => $post['task_id']])->one();

        if ($task) {
            if (!Yii::$app->user->can('admin')) {
                if (PlannedTask::isEndStatus($task)) {
                    Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                    return $this->redirect(['/tasks/view/' . $task->id]);
                }
            }

            $task->stoves_id = $post['stove_id'];
            $task->complex_id = Stoves::find()->select('complex_id')->where(['id' => $task->stoves_id])->scalar();
            $this->taskStart($task);
            $task->save();

            //$task->validate();
            //print_r($task->getErrors()); exit;

            Logs::write($task, Logs::ACTION_TASK_UPDATE);
            return $task;
        }

        return false;

    }

    public function actionUpdateTaskParameter()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $post = Yii::$app->request->post();

        if (in_array($post['parameter'], ['material_id', 'detail_id', 'count_bush', 'loading_fact', 'temperature', 'stoves_id'])) {
            $currentTask = PlannedTask::find()->where(['id' => $post['id']])->one();
            if(!$currentTask){
                Yii::$app->session->setFlash('error', 'Не найдено');
                return $this->redirect(['/tasks']);
            }

            if (!Yii::$app->user->can('admin')) {
                if (PlannedTask::isEndStatus($currentTask)) {
                    Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                    return $this->redirect(['/tasks/view/' . $currentTask->id]);
                }
            }
            $currentTask->{$post['parameter']} = $post['value'];
            $currentTask->save();

            if (!PlannedTask::isEndStatus($currentTask) or Yii::$app->user->can('admin')) {

                //$this->taskStart($currentTask);
                //$currentTask->save();

                Logs::write($currentTask, Logs::ACTION_TASK_UPDATE);

            } else {
                Yii::$app->session->setFlash('error', 'Данные не могут быть изменены!');
                return $this->redirect(['tasks/view/' . $currentTask->id]);
            }

            return $currentTask;
        }
        return false;
    }

    public function taskStart($model): void
    {
        if($model->smelter_id == null){
            $model->smelter_id = Yii::$app->user->identity->id;
        }
        
        if($model->loading_fact != null && $model->stoves != null){
            $model->status = PlannedTask::IN_PROGRESS;
        }

        $model->dateStart = date('Y-m-d H:i:s', time() + 3 * 3600);

        if($model->task_number == null and $model->stoves_id != null){

            $startOfYear = date('Y-01-01');
            $endOfYear = date('Y-12-31');

            $count = PlannedTask::find()
                ->select(['task_number'])
                ->andWhere(['stoves_id' => $model->stoves_id])
                ->andWhere(['between', 'date', $startOfYear, $endOfYear])
                ->andWhere(['IS NOT', 'task_number', null])
                ->orderBy(['task_number' => SORT_DESC])
                ->scalar() ?? 0;

            if ($count == 0) {
                $model->task_number = Yii::$app->params['details'][date('Y')][$model->stoves_id] ?? 1;
            } else {
                $model->task_number = $count + 1;
            }
        }


        $model->save();

    }



}