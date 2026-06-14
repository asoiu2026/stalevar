<?php
namespace backend\models\db;

use backend\models\BaseModel;
use common\models\User;
use yii\db\ActiveRecord;
use yii\db\Expression;

class PlannedTaskAudio extends BaseModel
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'planned_task_audio';
    }
    public function fields(): array
    {
        return [
            'id',
            'task_id',
            'file_id',
            'datetime',
        ];
    }

    public function rules(): array
    {
        return [
            [['id', 'task_id', 'file_id', 'file_id'], 'integer'],
        ];
    }

    public function getFile()
    {
        return $this->hasOne(Files::classname(), ['id' => 'file_id']);
    }

    public function getTask()
    {
        return $this->hasOne(PlannedTask::classname(), ['id' => 'task_id']);
    }

    public function modelName(): string
    {
        $task = PlannedTask::findBase()->where(['id' => $this->task_id])->one();
        return "Звукозапись по задаче ".$task->date." Комплекс ".$task->complex_id."";
    }

}
