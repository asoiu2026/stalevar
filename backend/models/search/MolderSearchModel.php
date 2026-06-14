<?php

namespace backend\models\search;

use backend\models\db\PlannedTask;
use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class MolderSearchModel extends Model
{
    public $date;
    public $material_id;
    public $complex_id;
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

    public function search(int $id = null, string $date = ''): ActiveDataProvider
    {

        $query = PlannedTask::find();

        $query->joinWith('material');
        $query->joinWith('master');
        $query->joinWith('smelter');
        $query->joinWith('molder');
        $query->joinWith('lab');

        if ($date) {
            $query->andWhere(['date' => $date]);
        } else {
            $query->andWhere(['date' => date('Y-m-d', time())]);
        }

        $query->andWhere([
            PlannedTask::tableName().'.status' => [
                PlannedTask::SENT_FOR_MOLDING,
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


        if ($id !== null) {
            $query->andWhere([PlannedTask::tableName() . '.id' => $id]);
        }

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [],
            'sort' => [
                'attributes' => [
                    'status_molding' => [
                        'asc' => new \yii\db\Expression("
                            CASE 
                                WHEN status_molding = ".PlannedTask::FORMING_PROGRESS." THEN 1
                                ELSE 2
                            END ASC
                            "),
                        'desc' => new \yii\db\Expression("
                            CASE 
                               WHEN status_molding = ".PlannedTask::FORMING_PROGRESS." THEN 1
                                ELSE 2
                            END DESC
                        "),
                    ],
                ],
            ],
        ]);


        if (!$this->validate()) {
            return $provider;
        }

        return $provider;
    }
}
