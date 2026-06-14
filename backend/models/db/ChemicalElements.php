<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class ChemicalElements extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }
    public static function tableName()
    {
        return 'chemical_elements';
    }

    public function fields()
    {
        return [
            'id',
            'name',
        ];
    }
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['name', ], 'string', 'max' => 255],
        ];
    }

}
