<?php
namespace backend\models\search;

use backend\models\db\PlannedTask;
use yii\base\Model;
use yii\data\ActiveDataProvider;


class PlannedTasksSearchModel extends Model
{
    public $date;
    public $material_id;
    public $detail_id;
    public $count_details_bush;
    public $count_bush;
    public $min_weight;
    private $startDate;
    private $endDate;

    public function fields()
    {
        return [
            'date',
            'material_id',
            'detail_id',
            'count_details_bush',
            'count_bush',
            'min_weight'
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
                'min_weight'
            ], 'safe'],
        ];
    }
    public function attributeLabels() : array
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

    public function search($startDate, $endDate, int $complex_id): ActiveDataProvider
    {

        $pageSize = 50;

        $this->startDate = $startDate;
        $this->endDate = $endDate;

        $query = PlannedTask::find();

        $query->joinWith('material');
        $query->joinWith('master');
        $query->joinWith('smelter');
        $query->joinWith('molder');
        $query->joinWith('lab');

        $query->andWhere(['complex_id' => $complex_id]);

        if ($this->startDate && $this->endDate) {
            $query->andWhere(['between', 'date', $this->startDate, $this->endDate]);
        } else {
            $query->andWhere(['date' => date('Y-m-d')]);
        }

        $query->orderBy(['priority' => SORT_DESC]);

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $pageSize,
            ],
            'sort' => false
        ]);

        if(!$this->validate()){
            return $provider;
        }

        return $provider;
    }
}
