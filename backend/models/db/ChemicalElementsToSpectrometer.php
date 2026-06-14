<?php
namespace backend\models\db;

use yii\db\ActiveRecord;

class ChemicalElementsToSpectrometer extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName()
    {
        return 'chemical_elements_to_spectrometer';
    }

    public function fields()
    {
        return [
            'id',
            'task_id',
            'sample_id',
            'element_id',
            'value',
        ];
    }
    public function rules()
    {
        return [
            [['id','task_id', 'sample_id', 'element_id'], 'integer'],
            [['value'], 'double'],
        ];
    }
    public function getElement()
    {
        return $this->hasOne(ChemicalElements::class, ['id' => 'element_id']);
    }

}
