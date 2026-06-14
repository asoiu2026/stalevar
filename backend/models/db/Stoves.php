<?php
namespace backend\models\db;

use backend\models\BaseModel;
use yii\db\ActiveRecord;

class Stoves extends BaseModel
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'stoves';
    }
    public function fields(): array
    {
        return [
            'id',
            'complex_id',
            'name',
        ];
    }

    public function rules(): array
    {
        return [
            [['id', 'complex_id'], 'integer'],
            ['name', 'string'],
        ];
    }

    public function modelName(): string
    {
        return $this->name;
    }
}
