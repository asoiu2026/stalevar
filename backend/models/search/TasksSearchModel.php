<?php

namespace backend\models\search;
use backend\models\db\PlannedTask;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class TasksSearchModel extends Model
{
    public $date;
    public $material_id;
    public $detail_id;
    public $count_details_bush;
    public $count_bush;
    public $min_weight;
    public $stoves_id;

    public function fields()
    {
        return [
            'date',
            'material_id',
            'detail_id',
            'count_details_bush',
            'count_bush',
            'min_weight',
            'loading_fact',
            'temperature',
            'stoves_id'
        ];
    }

    public function rules()
    {
        return [
            [[
                'date',
                'material_id',
                'detail_id',
                'count_details_bush',
                'count_bush',
                'min_weight',
                'loading_fact',
                'temperature',
                'stoves_id'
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
            'count_details_bush' => 'Количество деталей в кусте',
            'count_bush' => 'Количество кустов',
            'min_weight' => 'Мин вес плавки кг',
            'loading_fact' => 'Факт загрузки кг',
            'temperature' => 'Температура слива',
            'stoves_id' => '№ печи'
        ];
    }

    public function search(string $date, int $complex_id): ActiveDataProvider
    {

        $query = PlannedTask::find();

        $query->joinWith('material');
        $query->joinWith('complexes');

        $query->andWhere(['complex_id' => $complex_id]);

        if ($date) {
            $query->andWhere(['date' => $date]);
        } else {
            $date = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));
            $query->andWhere(['date' => $date->format('Y-m-d')]);
        }

        $query->andWhere([
            'status' => [
                PlannedTask::SENT_TO_WORK,
                PlannedTask::LAB_ALLOW,
                PlannedTask::IN_PROGRESS,
                PlannedTask::FORMING_END,
                PlannedTask::LAB_RESEARCH,
                PlannedTask::LAB_COMPLETED_BAD,
                PlannedTask::LAB_COMPLETED_GOOD,
                PlannedTask::LAB_ALLOW_WITH_DEVIATION,
                PlannedTask::FAIL_AFL,
                PlannedTask::DRAINING_IN_MOLDS,
                PlannedTask::STOVE_ERROR,
                PlannedTask::FINISHED_SUCCESS,
                PlannedTask::FINISHED_WITH_DEVIATION,
            ]
        ]);

        $query->orderBy(['priority' => SORT_DESC]);
       // $query->limit(1);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => false,
            'sort' => [
                'attributes' => [
                    'status' => [
                        'asc' => new \yii\db\Expression("
                            CASE 
                                WHEN status = ".PlannedTask::IN_PROGRESS." THEN 1
                                ELSE 2
                            END ASC
                            "),
                        'desc' => new \yii\db\Expression("
                            CASE 
                               WHEN status = ".PlannedTask::IN_PROGRESS." THEN 1
                                ELSE 2
                            END DESC
                        "),
                    ],
                ],
            ],
        ]);
    }
}
