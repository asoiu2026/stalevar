<?php

namespace backend\models\db;

use yii\db\ActiveRecord;

class Complexes extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName()
    {
        return 'complexes';
    }

    public function fields()
    {
        return [
            'id',
            'name',
        ];
    }
    public function rules(): array
    {
        return [
            [['id'], 'integer'],
            ['name', 'string', 'max' => 255],

        ];
    }

    public static function getComplexes()
    {
        $result = self::find()->all();
        $data = [];

        foreach ($result as $item) {
            $data[$item->id] = $item->name;
        }

        return $data;
    }
}
