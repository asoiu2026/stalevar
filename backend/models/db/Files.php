<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class Files extends ActiveRecord
{
    const TYPE_EXCEL = 1;
    const TYPE_AUDIO = 2;

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'files';
    }
    public function fields(): array
    {
        return [
            'id',
            'name',
            'dir',
            'type',
        ];
    }

    public function rules(): array
    {
        return [
            [['id', 'type'], 'integer'],
            [['dir', 'name'], 'string'],
        ];
    }




}
