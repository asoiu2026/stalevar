<?php

namespace backend\models\db;

use backend\helpers\Status;
use backend\models\BaseModel;
use common\models\User;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;
use yii2tech\ar\softdelete\SoftDeleteBehavior;

class PlannedTasksUsers extends BaseModel
{

    public static function tableName(): string
    {
        return 'planned_tasks_users';
    }

    public function fields()
    {
        return [
            'id',
            'task_id',
            'user_id',
            'created_at',
            'updated_at',
            'role',
        ];
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
            'softDeleteBehavior' => [
                'class' => SoftDeleteBehavior::class,
                'softDeleteAttributeValues' => [
                    'is_deleted' => 1,
                ],
                'restoreAttributeValues' => [
                    'is_deleted' => 0,
                ],
            ],
        ];


    }
    public function rules(): array
    {
        return [
            [['task_id', 'user_id', 'role'], 'required'],
            [['task_id', 'user_id'], 'integer'],
            [['role'], 'string'],
        ];
    }

    public function modelName(): string
    {
        return '';
    }

    public function getSoftDeleteAttributeValues()
    {
        return [
            'is_deleted' => 1,
        ];
    }

    public function getRestoreAttributeValues()
    {
        return [
            'is_deleted' => 0,
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::classname(), ['id' => 'user_id']);
    }

}
