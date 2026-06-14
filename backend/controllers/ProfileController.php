<?php

namespace backend\controllers;

use backend\models\db\Logs;
use backend\models\forms\UserForm;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\widgets\ActiveForm;

class ProfileController extends SiteController
{

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => [
                            'admin',
                            'master',
                            'smelter',
                            'controller',
                            'molder',
                            'technologist'
                        ],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $id = Yii::$app->user->identity->getId();
        $title = 'Редактирование профиля';

        $model = UserForm::findOne($id);
        $model->scenario = $model::SCENARIO_UPDATE;

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            $model->image_upload = UploadedFile::getInstance($model, 'image_upload');
            if ($uploadedFile = $model->upload()) {
                if ($uploadedFile) $model->image = $uploadedFile;
            }
            $model->save();
            Logs::write($model, Logs::ACTION_PROFILE_EDIT);
        }


        $this->view->params['breadcrumbs'] = [
            '#' => $title
        ];

        return $this->render('index', [
            'title' => $title,
            'model' => $model,
        ]);

    }

}
