<?php

namespace backend\widgets;

use Yii;

class SideMenu extends \yii\base\Widget
{
    public $type;

    public function init()
    {
        parent::init();
    }

    public function run()
    {

        $controller = Yii::$app->controller->id;
        $action = Yii::$app->controller->action->id;

        $menu = [
            [
                'icon' => 'fa fa-home',
                'title' => 'Главная',
                'link' => '/',
                'controller' => 'site',
                'action' => 'index',
                'roles' => ['*'],
            ],
            [
                'icon' => 'fa fa-user',
                'title' => 'Профиль',
                'link' => '/profile',
                'controller' => 'profile',
                'action' => 'index',
                'roles' => ['*'],
            ],
            [
                'icon' => 'fa fa-users',
                'title' => 'Пользователи',
                'controller' => 'users',
                'roles' => ['admin'],
                'subitems' => [
                    [
                        'link' => '/users',
                        'caption' => 'Реестр',
                        'controller' => 'users',
                        'action' => 'index'
                    ],
                    [
                        'link' => '/users/editor',
                        'caption' => 'Добавить',
                        'controller' => 'users',
                        'action' => 'editor'
                    ],
                ]
            ],
            [
                'icon' => 'fa fa-list-alt',
                'title' => 'Справочники',
                'controller' => ['materials', 'details', 'modifiers'],
                'roles' => ['admin', 'technologist'],
                'subitems' => [
                    [
                        'link' => '/materials',
                        'caption' => 'Материалы',
                        'controller' => 'materials',
                        'action' => 'index'
                    ],
                    [
                        'link' => '/details',
                        'caption' => 'Детали',
                        'controller' => 'details',
                        'action' => 'index'
                    ],
                    [
                        'link' => '/modifiers',
                        'caption' => 'Модификаторы',
                        'controller' => 'modifiers',
                        'action' => 'index'
                    ],
                    [
                        'link' => '/flasks',
                        'caption' => 'Опоки',
                        'controller' => 'flasks',
                        'action' => 'index',
                        'roles' => ['admin'],
                    ],
                    [
                        'link' => '/events',
                        'caption' => 'События',
                        'controller' => 'events',
                        'action' => 'index'
                    ],
                ]
            ],
            [
                'icon' => 'fa fa-area-chart',
                'title' => 'Отчеты',
                'controller' => ['reports'],
                'roles' => ['admin', 'technologist', 'controller'],
                'subitems' => [
                    [
                        'link' => '/reports/logs',
                        'caption' => 'Действия в системе',
                        'controller' => 'reports',
                        'action' => 'logs',
                        'roles' => ['admin'],
                    ],
                    [
                        'link' => '/reports/smelt',
                        'caption' => 'Отчет по плавкам',
                        'controller' => 'reports',
                        'action' => 'smelt',
                        'roles' => ['admin', 'technologist', 'controller'],
                    ],
                    [
                        'link' => '/reports/samples',
                        'caption' => 'Отчет по пробам',
                        'controller' => 'reports',
                        'action' => 'samples',
                        'roles' => ['admin', 'technologist', 'controller'],
                    ],
                ]
            ],
            [
                'icon' => 'fa fa-list',
                'title' => 'Плановые задачи',
                'link' => '/master',
                'controller' => 'master',
                'action' => 'index',
                'roles' => ['admin', 'master'],
            ],
            [
                'icon' => 'fa fa-bolt',
                'title' => 'Задачи плавильщика',
                'link' => '/tasks',
                'controller' => 'tasks',
                'action' => 'index',
                'roles' => ['smelter', 'admin'],
            ],
            [
                'icon' => 'fa fa-bolt',
                'title' => 'Задачи лаборатории',
                'link' => '/lab',
                'controller' => 'lab',
                'action' => 'index',
                'roles' => ['controller', 'admin'],
            ],
            [
                'icon' => 'fa fa-bolt',
                'title' => 'Задачи формовщика',
                'link' => '/molder',
                'controller' => 'molder',
                'action' => 'index',
                'roles' => ['molder', 'admin'],
            ],
            /*
            [
                'icon' => 'fa fa-bolt',
                'title' => 'Опоки',
                'link' => '/flasks',
                'controller' => 'flasks',
                'action' => 'index',
                'roles' => ['molder'],
            ],
            */
            [
                'icon' => 'fa fa-industry',
                'title' => 'Хелперы',
                'controller' => ['helpers'],
                'roles' => ['admin'],
                'subitems' => [
                    [
                        'link' => '/helpers/detailschanger',
                        'caption' => 'Обмен деталями',
                        'controller' => 'helpers',
                        'action' => 'detailschanger',
                        'roles' => ['admin'],
                    ],
                ]
            ],
        ];


        return $this->render('side_menu/' . $this->type, [
            'menu' => $menu,
            'controller' => $controller,
            'action' => $action,
        ]);
    }

    public static function checkAccess($roles): bool
    {

        if(!Yii::$app->user->id){
            return false;
        }
        $currentRole = array_keys(\Yii::$app->authManager->getRolesByUser(Yii::$app->user->id))[0];
        if(in_array('*', $roles)){
            return true;
        }
        return in_array($currentRole, $roles);
    }

}