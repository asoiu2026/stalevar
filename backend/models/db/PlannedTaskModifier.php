<?php
namespace backend\models\db;

use backend\models\BaseModel;
use common\models\User;
use yii\db\ActiveRecord;

class PlannedTaskModifier extends BaseModel
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'planned_task_modifier';
    }
    public function fields(): array
    {
        return [
            'id',
            'chemical_element_id',
            'task_id',
            'sample_id',
            'modifier_id',
            'mass_modifier',
            'mass_material',
            'datetime',
            'data',
            'step'
        ];
    }

    public function rules(): array
    {
        return [
            [[
                'id',
                'chemical_element_id',
                'task_id',
                'sample_id',
                'modifier_id',
                'step'
            ], 'integer'],
            [['mass_modifier', 'mass_material'], 'number'],
            [['datetime', 'data'], 'safe'],
        ];
    }

    public function getTask()
    {
        return $this->hasOne(PlannedTask::classname(), ['id' => 'task_id']);
    }

    public function getModifier()
    {
        return $this->hasOne(Modifiers::classname(), ['id' => 'modifier_id']);
    }

    public function modelName(): string
    {
        //return '';
        return "Модификатор применен: ".$this->modifier->name;
    }

}
