<?php

namespace backend\models\db;

use backend\models\BaseModel;
use Yii;
use yii\helpers\ArrayHelper;

class Logs extends BaseModel
{

    const ACTION_TASK_CREATE = 1;      //
    const ACTION_TASK_UPDATE = 2;      //
    const ACTION_TASK_DELETE = 3;      //
    const ACTION_PLAN_SEND = 4;      //
    const ACTION_TASK_PRIORITY_CHANGE = 5;      //
    const ACTION_DETAIL_CREATE = 6;      //
    const ACTION_DETAIL_UPDATE = 7;      //
    const ACTION_DETAIL_DELETE = 8;      //
    const ACTION_SAMPLE_CREATE = 9;      //
    const ACTION_MATERIAL_CREATE = 10;      //
    const ACTION_MATERIAL_UPDATE = 11;      //
    const ACTION_MATERIAL_DELETE = 12;      //
    const ACTION_MODIFIER_CREATE = 13;      //
    const ACTION_MODIFIER_UPDATE = 14;      //
    const ACTION_MODIFIER_DELETE = 15;      //
    const ACTION_PROFILE_EDIT = 16;      //
    const ACTION_USER_LOGIN = 17;      //
    const ACTION_USER_LOGOUT = 18;      //

    const ACTION_USER_CREATE = 19;      //
    const ACTION_USER_UPDATE = 20;      //
    const ACTION_USER_DELETE = 21;      //
    const ACTION_AUDIO_SAVE = 22;      //
    const ACTION_AUDIO_DELETE = 23;      //
    const ACTION_MODIFIER_CALCULATED = 24;      //

    const ACTION_STOVE_BREAK = 25;      //
    const ACTION_FLASK_CREATE = 26;      //
    const ACTION_FLASK_UPDATE = 27;      //
    const ACTION_FLASK_DELETE = 28;      //

    const ACTION_EVENT_CREATE = 29;      //
    const ACTION_EVENT_UPDATE = 30;      //
    const ACTION_EVENT_DELETE = 31;      //
    const ACTION_FINAL_SAMPLE = 32;      //
    const ACTION_MECH_SAMPLE = 322;      //
    const ACTION_DETAIL_FLASK_UPDATE = 33;      //
    const ACTION_TASK_CLONED = 34;      //

    const ACTION_TASK_STATUS_0 = 100;      //
    const ACTION_TASK_STATUS_1 = 101;      //
    const ACTION_TASK_STATUS_2 = 102;      //
    const ACTION_TASK_STATUS_3 = 103;      //
    const ACTION_TASK_STATUS_4 = 104;      //
    const ACTION_TASK_STATUS_5 = 105;      //
    const ACTION_TASK_STATUS_6 = 106;      //
    const ACTION_TASK_STATUS_7 = 107;      //
    const ACTION_TASK_STATUS_8 = 108;      //
    const ACTION_TASK_STATUS_9 = 109;      //
    const ACTION_TASK_STATUS_10 = 110;      //
    const ACTION_TASK_STATUS_11 = 111;      //
    const ACTION_TASK_STATUS_12 = 112;      //
    const ACTION_TASK_STATUS_13 = 113;      //
    const ACTION_TASK_STATUS_14 = 114;      //
    const ACTION_TASK_STATUS_15 = 115;      //
    const ACTION_TASK_STATUS_16 = 116;      //

    const ACTION_FLASK_STATUS_0 = 200;      //
    const ACTION_FLASK_STATUS_1 = 201;      //
    const ACTION_FLASK_STATUS_2 = 202;      //
    const ACTION_FLASK_STATUS_3 = 203;      //
    const ACTION_FLASK_STATUS_4 = 204;      //
    const ACTION_FLASK_STATUS_5 = 205;      //


    public static function tableName(): string
    {
        return 'logs';
    }

    public function fields(): array
    {
        return [
            'id',
            'model',
            'model_id',
            'action_id',
            'user_id',
            'datetime',
            'parameters'
        ];
    }

    public function rules(): array
    {
        return [
            [[
                'id',
                'model',
                'model_id',
                'action_id',
                'user_id',
                'datetime',
                'parameters'
            ], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'model' => 'Сущность системы',
            'model_id' => 'ID сущности системы',
            'action_id' => 'Действие',
            'user_id' => 'Пользователь',
            'datetime' => 'Время',
            'parameters' => 'Дополнительные параметры'
        ];
    }

    public static function write($model, $action_id, $user_id = null): bool
    {

        if (!$user_id) $user_id = Yii::$app->user->identity->id;

        $logModel = new Logs();

        $logModel->model = $model::class;
        $logModel->model_id = $model->id;
        $logModel->action_id = $action_id;
        $logModel->user_id = $user_id;
        $logModel->parameters = json_encode($model->getAttributes());

        $logModel->save();

        return true;

    }

    public static function getStatusList(): array
    {
        return [
            self::ACTION_TASK_CREATE => 'Задача создана',
            self::ACTION_TASK_UPDATE => 'Задача обновлена',
            self::ACTION_TASK_DELETE => 'Задача удалена',
            self::ACTION_PLAN_SEND => 'План отправлен',
            self::ACTION_TASK_PRIORITY_CHANGE => 'Изменен приоритет задач',
            self::ACTION_DETAIL_CREATE => 'Деталь создана',
            self::ACTION_DETAIL_UPDATE => 'Деталь обновлена',
            self::ACTION_DETAIL_DELETE => 'Деталь удалена',
            self::ACTION_SAMPLE_CREATE => 'Проба создана',
            self::ACTION_MATERIAL_CREATE => 'Материал создан',
            self::ACTION_MATERIAL_UPDATE => 'Материал обновлен',
            self::ACTION_MATERIAL_DELETE => 'Материал удален',
            self::ACTION_MODIFIER_CREATE => 'Модификатор создан',
            self::ACTION_MODIFIER_UPDATE => 'Модификатор обновлен',
            self::ACTION_MODIFIER_DELETE => 'Модификатор удален',
            self::ACTION_PROFILE_EDIT => 'Профиль отредактирован',
            self::ACTION_USER_LOGIN => 'Пользователь авторизован',
            self::ACTION_USER_LOGOUT => 'Пользователь вышел из системы',
            self::ACTION_USER_CREATE => 'Пользователь создан',
            self::ACTION_USER_UPDATE => 'Пользователь обновлен',
            self::ACTION_USER_DELETE => 'Пользователь удален',
            self::ACTION_AUDIO_SAVE => 'Звук записан',
            self::ACTION_AUDIO_DELETE => 'Звук удален',

            self::ACTION_TASK_STATUS_0 => 'Задача создана',
            self::ACTION_TASK_STATUS_1 => 'Отправлена на формовку',

            self::ACTION_TASK_STATUS_2 => 'Идет формовка',
            self::ACTION_TASK_STATUS_3 => 'Формовка окончена',
            self::ACTION_TASK_STATUS_4 => 'Ошибка формовки',

            self::ACTION_TASK_STATUS_5 => 'В работе',
            self::ACTION_TASK_STATUS_6 => 'Сдано в лабораторию',

            self::ACTION_TASK_STATUS_7 => 'Проба не принята',
            self::ACTION_TASK_STATUS_8 => 'Проба принята',
            self::ACTION_TASK_STATUS_9 => 'Разлив разрешен',

            self::ACTION_TASK_STATUS_10 => 'Задача завершена',
            self::ACTION_TASK_STATUS_11 => 'Выпуск с отклонением',
            self::ACTION_TASK_STATUS_12 => 'Задача отправлена мастером на плавку',
            self::ACTION_TASK_STATUS_13 => 'Поломка АФЛ',
            self::ACTION_TASK_STATUS_14 => 'Разлив разрешен с отклонениями',
            self::ACTION_TASK_STATUS_15 => 'Слив по изложницам',
            self::ACTION_TASK_STATUS_16 => 'Неисправность печи',

            self::ACTION_MODIFIER_CALCULATED => 'Модификатор расчитан',
            self::ACTION_STOVE_BREAK => 'Поломка печи',
            self::ACTION_FLASK_CREATE => "Опока создана",
            self::ACTION_FLASK_UPDATE => "Опока обновлена",
            self::ACTION_FLASK_DELETE => "Опока удалена",

            self::ACTION_EVENT_CREATE => "Событие создано",
            self::ACTION_EVENT_UPDATE => "Событие обновлено",
            self::ACTION_EVENT_DELETE => "Событие удалено",

            self::ACTION_FLASK_STATUS_0 => "Опока - Все хорошо",
            self::ACTION_FLASK_STATUS_1 => "Разрушение куста",
            self::ACTION_FLASK_STATUS_2 => "Неисправность оборудования",
            self::ACTION_FLASK_STATUS_3 => "Ошибка формовки",
            self::ACTION_FLASK_STATUS_4 => "Недолив",
            self::ACTION_FLASK_STATUS_5 => "Не залито",
            self::ACTION_FINAL_SAMPLE => "Установлена финальная проба",

            self::ACTION_DETAIL_FLASK_UPDATE => "Деталь использована при формовке",
            self::ACTION_TASK_CLONED => "Задача клонирована",
            self::ACTION_MECH_SAMPLE => "Установлена проба мех. образца"

        ];

    }

    public static function getLabels($status): string
    {

        return ArrayHelper::getValue(self::getStatusList(), $status);

    }

}
