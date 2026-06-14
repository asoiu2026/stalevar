<?php

namespace backend\models;


use backend\helpers\Status;
use yii2tech\ar\softdelete\SoftDeleteBehavior;
use yii2tech\ar\softdelete\SoftDeleteQueryBehavior;
use yii\db\ActiveRecord;
class BaseModel extends ActiveRecord
{

    public static function getDb()
    {
        return \Yii::$app->db;
    }


    public function behaviors(): array
    {
        return array_merge(parent::behaviors(), [
            'softDeleteBehavior' => [
                'class' => SoftDeleteBehavior::class,
                'softDeleteAttributeValues' => ['is_deleted' => Status::DELETED],
                'replaceRegularDelete' => true,
            ],
        ]);

    }

    public static function find()
    {
        $query = parent::find();
        $query->attachBehavior('softDelete', SoftDeleteQueryBehavior::className());
        return $query->notDeleted();
    }

    public static function findBase()
    {
        $query = parent::find();
        return $query;
    }

}