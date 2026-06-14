<?php

namespace backend\models\db;

use backend\models\BaseModel;
use common\models\User;
use Yii;

class Plan extends BaseModel
{

    public static function tableName()
    {
        return 'plan';
    }

    public function fields()
    {
        return [
            'id',
            'date',
            'complex_id',
        ];
    }
    public function attributeLabels() : array
    {
        return [
            'id' => 'ID',
            'date' => 'Дата',
            'complex_id' => 'Комплекс',
        ];
    }

    public function rules(): array
    {
        return [
            [['date', 'complex_id'], 'required'],
        ];
    }

    public function getPlannedTask()
    {
        return $this->hasMany(PlannedTask::classname(), [
            'date' => 'date',
            'complex_id' => 'complex_id',
        ]);
    }

    public function modelName(): string
    {
        return 'Плановое задание от '.$this->date. '. Комплекс '.$this->complex_id;
    }

}
