<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class ChemicalElementsToModifier extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName()
    {
        return 'chemical_elements_to_modifier';
    }

    public function fields()
    {
        return [
            'id',
            'element_id',
            'modifier_id',
            'min',
            'max',
            'loss'
        ];
    }
    public function rules()
    {
        return [
            [['id','element_id', 'modifier_id'], 'integer'],
            [['min', 'max', 'loss'], 'double'],
        ];
    }
    public function getElement()
    {
        return $this->hasOne(ChemicalElements::class, ['id' => 'element_id']);
    }

}
