<?php
// для лаборант-контролеров
namespace backend\controllers;

use backend\helpers\CommonHelper;
use backend\models\db\Logs;
use backend\models\db\Materials;
use backend\models\db\Plan;
use backend\models\db\PlannedTask;
use backend\models\db\Samples;
use backend\models\db\Stoves;
use backend\models\forms\UploadForm;
use backend\models\search\LabSearchModel;
use backend\models\search\TasksSearchModel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;


class LabController extends SiteController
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
                        'actions' => ['index', 'editor', 'delete'],
                        'roles' => ['admin', 'controller'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $date = Yii::$app->request->get('date', null) ?? date('Y-m-d');
        $this->view->params['container_class'] = 'container-fluid';

        $searchModel = new LabSearchModel();
        $dataProvider = $searchModel->search(null, $date);

        $this->view->params['breadcrumbs'] = [
            "#" => 'Лаборатория'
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

        $actual_task_list = (new LabSearchModel())->search(null, $post['date'])->getModels();

        foreach ($actual_task_list as $task) {

            if (!isset($current_task_list[$task->id])) {
                return ['updated' => true, 'caption' => 'Добавлена новая задача'];
            }

            if ($current_task_list[$task->id]['status_id'] != $task->status) {
                return ['updated' => true, 'caption' => 'Обновился статус у задачи'];
            }
        }

        return ['updated' => false];

    }

    public function actionView($id)
    {
        $model = $this->findModel($id);

        $stove = Stoves::find()->where(['id' => $model->stoves_id])->one();

        list($allModels, $chemicalElements) = CommonHelper::getParams($model->material_id);
        $material = Materials::find()->where(['id' => $model->material_id])->one();

        // загрузка xls документа
        $uploadModel = new UploadForm();
        if (Yii::$app->request->isPost) {
            if (!Yii::$app->user->can('admin')) {
                if (PlannedTask::isEndStatus($model)) {
                    Yii::$app->session->setFlash('error', 'Редактирование запрещено, дата не совпадает');
                    return $this->redirect(['/lab/view/' . $model->id]);
                }

                if(!$model->stoves){
                    Yii::$app->session->setFlash('error', 'Не выбрана печь');
                    return $this->redirect(['/lab/view/' . $model->id]);
                }

                if (in_array($model->status, [
                    PlannedTask::LAB_RESEARCH,
                    PlannedTask::LAB_COMPLETED_GOOD,
                    PlannedTask::LAB_ALLOW_WITH_DEVIATION,
                    PlannedTask::LAB_ALLOW,
                    PlannedTask::FINISHED_SUCCESS,
                    PlannedTask::FINISHED_WITH_DEVIATION
                ])) {
                    $uploadModel->xlsFile = UploadedFile::getInstance($uploadModel, 'xlsFile');
                    if ($uploadModel->upload($model)) {
                        return $this->refresh();
                    }
                } else {
                    Yii::$app->session->setFlash('error', 'Загрузка файла запрещена');
                    return $this->redirect(['lab/view/' . $model->id]);
                }
            }
            else{
                $uploadModel->xlsFile = UploadedFile::getInstance($uploadModel, 'xlsFile');
                if ($uploadModel->upload($model)) {
                    return $this->refresh();
                }
            }

        }

        $chemicalElementsToSpectrometer = [];

        $samples = Samples::find()
            ->where(['task_id' => $id])
            ->orderBy(['id' => SORT_DESC])
            ->all();

        foreach ($samples as $sample) {
            $stove_number = preg_replace('/[^0-9]/', '', $model->stoves->name);

            $chemicalElementsToSpectrometer[$sample->id]['id'] = $stove_number . '-' . str_pad($model->id, 5, '0', STR_PAD_LEFT) . '-' . $sample->id;
            $chemicalElementsToSpectrometer[$sample->id]['data'] = Samples::getChemicalElements($sample->id);
            $chemicalElementsToSpectrometer[$sample->id]['is_final'] = $sample->is_final;
            $chemicalElementsToSpectrometer[$sample->id]['is_mech'] = $sample->is_mech;
            $chemicalElementsToSpectrometer[$sample->id]['task_id'] = $sample->task_id;
            $chemicalElementsToSpectrometer[$sample->id]['name'] = $sample->name;
            $chemicalElementsToSpectrometer[$sample->id]['sample_id'] = $sample->id;
        }

        //echo '<pre>'; print_r($chemicalElementsToSpectrometer); exit;

        $this->view->params['breadcrumbs'] = [
            "/lab" => 'Лаборатория',
            "#" => 'Карта плавки'
        ];

        return $this->render('view', [
            'model' => $model,
            'id' => $id,
            'chemicalElements' => $chemicalElements,
            'samples' => $chemicalElementsToSpectrometer,
            'allModels' => $allModels,
            'stove' => $stove,
            'material' => $material,
            'uploadModel' => $uploadModel
        ]);

    }

    public function actionFinal($id)
    {
        $request = Yii::$app->request;
        $is_final = $request->get('is_final', 1);
        $sample_id = $request->get('sample_id');

        if ($is_final) {
            Samples::updateAll(['is_final' => 0], ['=', 'task_id', $id]);
        }

        $sample = Samples::find()
            ->where(['id' => $sample_id])
            ->one();

        $sample->is_final = $is_final;

        if ($is_final) {
            $sample->is_mech = 0;
        }

        $sample->save();

        Logs::write($sample, Logs::ACTION_FINAL_SAMPLE);

        return $this->redirect(['/lab']);

    }

    public function actionMech($id)
    {
        $request = Yii::$app->request;
        $is_mech = $request->get('is_mech', 1);
        $sample_id = $request->get('sample_id');

        if ($is_mech) {
            Samples::updateAll(['is_mech' => 0], ['=', 'task_id', $id]);
        }

        $sample = Samples::find()
            ->where(['id' => $sample_id])
            ->one();
        $sample->is_mech = $is_mech;

        if ($is_mech) {
            $sample->is_final = 0;
        }

        $sample->save();

        Logs::write($sample, Logs::ACTION_MECH_SAMPLE);

        return $this->redirect(['lab/view/' . $id]);

    }

    protected function findModel($id): PlannedTask
    {
        if (($model = PlannedTask::find()->with('stoves')->where(['id' => $id])->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested resource does not exist.');
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {
            if(PlannedTask::isEndStatus($model)){
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/lab/view/' . $model->id]);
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

    public function actionChangeStatus($id, $status)
    {

        $model = $this->findModel($id);

        if (!Yii::$app->user->can('admin')) {

            if (PlannedTask::isEndStatus($model)) {
                Yii::$app->session->setFlash('error', 'Редактирование запрещено');
                return $this->redirect(['/lab/view/' . $model->id]);
            }

            if ($model->status == PlannedTask::LAB_ALLOW_WITH_DEVIATION or $model->status == PlannedTask::LAB_ALLOW) {
                if ($status == PlannedTask::LAB_COMPLETED_BAD or $status == PlannedTask::LAB_COMPLETED_GOOD) {
                    Yii::$app->session->setFlash('error', 'Разлив уже разрешен!');
                    return $this->redirect(['lab/view/' . $model->id]);
                }
            }
        }

        $model->status = $status;
        $model->lab_id = Yii::$app->user->id;
        $model->save();

        $action = constant("backend\models\db\Logs::ACTION_TASK_STATUS_" . $status);
        Logs::write($model, $action);

        return $this->redirect(['lab/view/' . $id]);

    }

    public function actionDeleteSample()
    {
        $id = Yii::$app->request->get('id');
        $task_id = Yii::$app->request->get('task_id');

        $sample = Samples::findOne($id);
        if ($sample !== null) {
            $sample->is_deleted = 1;
            $sample->save();
            Yii::$app->session->setFlash('success', 'Проба удалена.');
        } else {
            Yii::$app->session->setFlash('error', 'Проба не найдена.');
        }

        return $this->redirect(['lab/view/'.$task_id]);

    }
}