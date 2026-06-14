<?php

namespace backend\models\db;


use yii\db\ActiveRecord;

class DetailsToMaterials extends ActiveRecord
{

    public static function tableName(): string
    {
        return 'details_to_materials';
    }

    public function fields(): array
    {
        return [
            'id',
            'detail_id',
            'material_id',
        ];
    }
    public function rules(): array
    {
        return [
            [['detail_id', 'material_id'], 'required'],
            [['detail_id', 'material_id'], 'integer'],
        ];
    }
}
