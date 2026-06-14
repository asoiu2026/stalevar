<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class ChemicalElementsToMaterial extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName()
    {
        return 'chemical_elements_to_material';
    }

    public function fields()
    {
        return [
            'id',
            'element_id',
            'material_id',
            'min',
            'max',
        ];
    }
    public function rules()
    {
        return [
            [['id','element_id', 'material_id'], 'integer'],
            [['min', 'max'], 'double'],
        ];
    }
    public function getElement()
    {
        return $this->hasOne(ChemicalElements::class, ['id' => 'element_id']);
    }

}
