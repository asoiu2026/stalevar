<?php

namespace backend\models\search;

use backend\models\db\PlannedTaskDetail;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class PlannedTasksDetailsSearchModel extends Model
{

    public $number_bush;

    public function fields()
    {
        return [
            'id',
            'task_id',
            'detail_id',
            'flask_id',
            'number_bush',
        ];
    }

    public function rules()
    {
        return [
            [[
                'task_id',
                'detail_id',
                'flask_id',
                'number_bush',
            ], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'material_id' => 'Материал',
            'date' => 'Дата',
            'detail_id' => 'Деталь',
            'count_details_bush' => 'Количество деталей в кусте, шт',
            'count_bush' => 'Количество кустов, шт',
            'min_weight' => 'Мин вес плавки, кг',
        ];
    }

    public function search(int $task_id): ActiveDataProvider
    {

        $pageSize = 50;

        $query = PlannedTaskDetail::find();

        $query->joinWith('detail');
        $query->joinWith('flasks');
        $query->where([PlannedTaskDetail::tableName() . '.task_id' => $task_id]);

        $query->orderBy([PlannedTaskDetail::tableName() . '.id' => SORT_DESC]);

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => false
        ]);

        if (!$this->validate()) {
            return $provider;
        }

        return $provider;

    }

}
