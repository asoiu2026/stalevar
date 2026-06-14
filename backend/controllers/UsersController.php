<?php

namespace backend\controllers;

use backend\assets\AppAsset;
use backend\models\db\Logs;
use backend\models\forms\UserForm;
use backend\models\search\UsersSearchModel;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Response;
use yii\widgets\ActiveForm;

class UsersController extends SiteController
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
                        'roles' => ['admin'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $searchModel = new UsersSearchModel();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $this->view->registerJsFile(Yii::getAlias('/js/users/main.js?x='.rand()), ['depends' => AppAsset::className()]);

        $this->view->params['breadcrumbs'] = [
            "#" => 'Реестр пользователей'
        ];

        return $this->render('list', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);

    }

    public function actionEditor()
    {

        $id = Yii::$app->request->get('id');
        $model = new UserForm();

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($id) {
            $user = User::findOne($id);
            $model->scenario = 'update';
            $title = 'Редактирование пользователя';
        } else {
            $user = new User();
            $model->scenario = 'create';
            $title = 'Создание пользователя';
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $user->status = 10;
            $user->username = $model->username;
            $user->email = $model->email;
            if (strlen($model->password)) {
                $user->setPassword($model->password);
                //$user->password = Yii::$app->security->generatePasswordHash($model->password);

            }
            $user->generateAuthKey();
            $user->save();
            $auth = Yii::$app->authManager;
            if ($id) { Yii::$app->authManager->revokeAll($id); }
            $auth->assign($auth->getRole($model->role), $user->id);

            if ($id) {
                Logs::write($user, Logs::ACTION_USER_CREATE);
            } else {
                Logs::write($user, Logs::ACTION_USER_UPDATE);
            }

            return $this->redirect('/users', 302);

        } else {

            if ($id) {
                $model->id = $id;
                $model->username = $user->username;
                $model->email = $user->email;
                $model->password = '';
                $model->role = key(Yii::$app->authManager->getRolesByUser($id));
            } else {
                $model->role = 'admin';
            }

        }

        $this->view->params['breadcrumbs'] = [
            "/users/" => 'Реестр пользователей',
            '#' => $title
        ];

        return $this->render('editor', [
            'title' => $title,
            'model' => $model,
        ]);

    }

    public function actionDelete()
    {

        $id = Yii::$app->request->get('id');

        $user = User::findOne($id);
        $user->status = 9;
        $user->save();

        Logs::write($user, Logs::ACTION_USER_DELETE);

        return $this->redirect('/users', 302);

    }

}