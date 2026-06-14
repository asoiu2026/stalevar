<?php

namespace backend\models\db;

use backend\models\BaseModel;


class DetailFlasks extends BaseModel // Опоки
{

    public static function tableName(): string
    {
        return 'flasks';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Название',
        ];
    }

    public function rules(): array
    {
        return [
            [['name'], 'required'],
            ['name', 'string'],
            [['name',], 'string', 'max' => 255],
        ];
    }
}
