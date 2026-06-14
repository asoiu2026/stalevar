<?php

namespace backend\controllers;

use backend\models\db\Logs;
use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends Controller
{


    public function beforeAction($action)
    {
        // your custom code here, if you want the code to run before action filters,
        // which are triggered on the [[EVENT_BEFORE_ACTION]] event, e.g. PageCache or AccessControl

        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->view->params['container_class'] = 'container';

        if (Yii::$app->user->isGuest) {
            if(Yii::$app->controller->action->id != 'login'){
                return $this->redirect('/site/login',301)->send();
            }
        }

        return true; // or false to not run the action
    }


    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],


                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post', 'get'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {

        $this->view->title = '';

        $userRole = array_key_first(\Yii::$app->authManager->getRolesByUser(Yii::$app->user->identity->id));

        $redirectPath = null;

        switch ($userRole) {
            case 'admin':
                $redirectPath = 'users';
                break;
            case 'master':
                $redirectPath = 'master';
                break;
            case 'smelter':
                $redirectPath = 'tasks';
                break;
            case 'controller':
                $redirectPath = 'lab';
                break;
            case 'molder':
                $redirectPath = 'molder';
                break;
            case 'technologist':
                $redirectPath = 'reports';
                break;
        }

        if ($redirectPath) {
            return Yii::$app->getResponse()->redirect($redirectPath);
        }

        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            Logs::write(Yii::$app->user->identity, Logs::ACTION_USER_LOGIN);
            return $this->goBack();
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {

        Logs::write(Yii::$app->user->identity, Logs::ACTION_USER_LOGOUT);

        Yii::$app->user->logout();

        return $this->goHome();
    }
}
