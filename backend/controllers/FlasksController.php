<?php

namespace backend\controllers;

use backend\models\db\Flasks;
use backend\models\db\Logs;
use backend\models\search\FlasksSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class FlasksController extends SiteController
{

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor', 'change-status'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete'],
                        'roles' => ['admin', 'molder'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['change-status'],
                        'roles' => ['molder'],
                    ],
                ],
            ],

        ];
    }

    public function actionIndex()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'Опоки'
        ];

        $searchModel = new FlasksSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {
        $this->view->params['breadcrumbs'] = [
            "/materials" => 'Опоки',
            "#" => 'Создание опок'
        ];

        $model = new Flasks();
        $model->status = Flasks::STATUS_SUCCESS;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_FLASK_CREATE); // TODO добавить в логи
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {

        $this->view->params['breadcrumbs'] = [
            "/materials" => 'Опоки',
            "#" => 'Редактирование опок'
        ];

        $model = $this->findModel($id);

        $model_loaded = $model->load(Yii::$app->request->post());

        $statusChanged = $model->getAttributes()['status'] != $model->getOldAttributes()['status'];

        if ($model_loaded && $model->save()) {
            Logs::write($model, Logs::ACTION_FLASK_UPDATE); // TODO добавить в логи

            if ($statusChanged) {
                Logs::write($model, constant("backend\models\db\Logs::ACTION_FLASK_STATUS_" . $model->status));
            }

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Logs::write($model, Logs::ACTION_FLASK_DELETE); // TODO добавить в логи
        return $this->redirect(['index']);
    }

    protected function findModel($id): Flasks
    {
        if (($model = Flasks::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('common', 'Не найдено.'));
    }

    public function actionChangeStatus()
    {

        $id = Yii::$app->request->get('id');
        $status = Yii::$app->request->get('status');
        $task_id = Yii::$app->request->get('task_id');
/*
        print_r($id);
        echo PHP_EOL;
        echo PHP_EOL;
        print_r($status);
        echo PHP_EOL;
        echo PHP_EOL;
        print_r($task_id);
        exit;

        */
        $model = $this->findModel($id);
        $model->status = $status;
        $model->save();

        return $this->goBack();

        return $this->redirect(['/molder/view/'.$task_id]);
    }


}