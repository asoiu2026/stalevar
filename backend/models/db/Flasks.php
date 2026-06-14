<?php

namespace backend\models\db;

use backend\models\BaseModel;


class Flasks extends BaseModel // Опоки
{
    const STATUS_SUCCESS = 0;
    const STATUS_BUSH_DESTROY = 1;
    const STATUS_EQUIPMENT_FAILURE = 2;
    const STATUS_MOLDING_ERROR = 3;
    const STATUS_UNDER_FILLING = 4; // Недолив
    const STATUS_NOT_FILLED = 5; // Незалито

    public static function tableName(): string
    {
        return 'flasks';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
            'status',
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
            'status' => 'Статус',
        ];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['status'], 'integer'],
            [['name',], 'string', 'max' => 255],
        ];
    }

    public static function getStatusesList(): array
    {
        return [
            self::STATUS_SUCCESS => 'Все хорошо',
            self::STATUS_BUSH_DESTROY => 'Разрушение куста',
            self::STATUS_EQUIPMENT_FAILURE => 'Неисправность оборудования',
            self::STATUS_MOLDING_ERROR => 'Ошибка формовки',
            self::STATUS_UNDER_FILLING => 'Недолив',
            self::STATUS_NOT_FILLED => 'Не залито',
        ];
    }
    public static function getStatuses($status): string
    {
        return match ($status) {
            self::STATUS_SUCCESS => 'Все хорошо',
            self::STATUS_BUSH_DESTROY => 'Разрушение куста',
            self::STATUS_EQUIPMENT_FAILURE => 'Неисправность оборудования',
            self::STATUS_MOLDING_ERROR => 'Ошибка формовки',
            self::STATUS_UNDER_FILLING => 'Недолив',
            self::STATUS_NOT_FILLED => 'Не залито',
        };
    }

    public static function getLabels($status): string
    {
        return match ($status) {

            self::STATUS_EQUIPMENT_FAILURE => 'warning',
            self::STATUS_SUCCESS=> 'success',

            self::STATUS_BUSH_DESTROY,
            self::STATUS_UNDER_FILLING,
            self::STATUS_NOT_FILLED => 'danger',

            self::STATUS_MOLDING_ERROR => 'dark',
        };
    }

    public function getEvent()
    {
        return $this->hasOne(Events::class, ['id' => 'event_id']);
    }

    public function modelName(): string
    {
        return $this->name;
    }

}
