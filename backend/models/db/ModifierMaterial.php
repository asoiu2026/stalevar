<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class ModifierMaterial extends ActiveRecord
{


    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'modifier_material';
    }
    public function fields(): array
    {
        return [
            'id',
            'modifier_id',
            'material_id'
        ];
    }

    public function rules(): array
    {
        return [
            [[
                'modifier_id',
                'material_id',
            ], 'integer'],
        ];
    }

}
