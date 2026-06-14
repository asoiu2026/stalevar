<?php

namespace backend\controllers;

use backend\models\db\Details;
use backend\models\db\Logs;
use backend\models\search\DetailsSearchModel;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;


class DetailsController extends SiteController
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
            "#" => 'Детали'
        ];

        $searchModel = new DetailsSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate()
    {

        $this->view->params['breadcrumbs'] = [
            "/details" => 'Детали',
            "#" => 'Создание детали'
        ];

        $model = new Details();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_DETAIL_CREATE);
            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate($id)
    {
        $this->view->params['breadcrumbs'] = [
            "/details" => 'Детали',
            "#" => 'Редактирование детали'
        ];

        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Logs::write($model, Logs::ACTION_DETAIL_UPDATE);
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
        Logs::write($model, Logs::ACTION_DETAIL_DELETE);
        return $this->redirect(['index']);
    }

    protected function findModel($id): Details
    {
        if (($model = Details::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('common', 'The requested resource does not exist.'));
    }


}