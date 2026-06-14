<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;

/**
 * Инициализатор RBAC выполняется в консоли php yii my-rbac/init
 */
class MyRbacController extends Controller
{

    public function actionInit()
    {
        $auth = Yii::$app->authManager;

        $auth->removeAll(); //На всякий случай удаляем старые данные из БД...

        // Создадим роли админа и редактора новостей
        $admin = $auth->createRole('admin');
        $master = $auth->createRole('master');
        $smelter = $auth->createRole('smelter');
        $controller = $auth->createRole('controller');
        $molder = $auth->createRole('molder');
        $technologist = $auth->createRole('technologist');

        // запишем их в БД
        $auth->add($admin);
        $auth->add($master);
        $auth->add($smelter);
        $auth->add($controller);
        $auth->add($molder);
        $auth->add($technologist);

        // Назначаем роль admin пользователю с ID 1
        $auth->assign($admin, 1);


    }
}