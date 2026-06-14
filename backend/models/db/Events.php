<?php

namespace backend\models\db;

use backend\models\BaseModel;

class Events extends BaseModel
{

    public static function tableName(): string
    {
        return 'events';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
        ];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            [['name',], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
        ];
    }
    public function modelName(): string
    {
        return $this->name;
    }
}
