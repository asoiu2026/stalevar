<?php

namespace backend\controllers;

use backend\models\db\Events;
use backend\models\db\Logs;
use backend\models\search\EventsSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class EventsController extends SiteController
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'editor'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'editor', 'delete'],
                        'roles' => ['admin', 'technologist'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $this->view->params['breadcrumbs'] = [
            "#" => 'События'
        ];

        $searchModel = new EventsSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {

        $this->view->params['breadcrumbs'] = [
            "/dictionary-events" => 'Словарь событий',
            "#" => 'Создание события'
        ];

        $model = new Events();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_EVENT_CREATE);
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->view->params['breadcrumbs'] = [
            "/events" => 'Словарь событий',
            "#" => 'Редактирование события'
        ];

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_EVENT_UPDATE);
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
        Logs::write($model, Logs::ACTION_EVENT_DELETE); // TODO добавить лог
        return $this->redirect(['index']);
    }

    protected function findModel($id): Events
    {
        if (($model = Events::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('common', 'The requested resource does not exist.'));
    }



}