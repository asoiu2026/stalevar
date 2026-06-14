<?php

namespace backend\models\search;

use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use backend\models\db\PlannedTasksUsers;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ReportSmeltSearchModel extends Model
{
    public $date_start;
    public $date_end;
    public $status_;
    public $master_id_;
    public $molder_id_;
    public $smelter_id_;
    public $lab_id_;
    public $complex_id_;
    public $material_id_;
    public $stoves_id_;
    public $detail_id_;
    public $number_bush_;
    public $filler_id_;
    public $task_number_;


    public function fields(): array
    {
        return [
            'date_start',
            'date_end',
            'status_',
            'master_id_',
            'molder_id_',
            'lab_id_',
            'smelter_id_',
            'complex_id_',
            'material_id_',
            'detail_id_',
            'stoves_id_',
            'number_bush_',
            'filler_id_',
            'task_number_',
        ];
    }

    public function rules()
    {
        return [
            [[
                'date_start',
                'date_end',
                'status_',
                'master_id_',
                'molder_id_',
                'lab_id_',
                'smelter_id_',
                'complex_id_',
                'material_id_',
                'detail_id_',
                'stoves_id_',
                'number_bush_',
                'filler_id_',
                'task_number_'
            ], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [

        ];
    }

    public function search(array $params): ActiveDataProvider
    {

        $this->load($params);

        $query = PlannedTask::find();

        $query->joinWith('material');
        $query->joinWith('master');
        $query->joinWith('molder');
        $query->joinWith('lab');
        $query->joinWith('smelter');
        $query->joinWith('filler');
        $query->joinWith('detailsWithDuplicates');
        $query->joinWith('taskDetails');
        $query->joinWith('filler');

        $query->andWhere([PlannedTask::tableName() . '.is_deleted' => 0]);

        if ($this->date_start) {
            $query->andWhere(['>=', PlannedTask::tableName() . '.date', $this->date_start]);
        }
        if ($this->date_end) {
            $query->andWhere(['<=', PlannedTask::tableName() . '.date', $this->date_end]);
        }
        if ($this->status_) {
            $query->andWhere(['or',
                [PlannedTask::tableName() . '.status' => $this->status_],
                [PlannedTask::tableName() . '.status_molding' => $this->status_]
            ]);
        }
        if ($this->master_id_) {
            $query->andWhere([PlannedTask::tableName() . '.creator_id' => $this->master_id_]);
        }

        if ($this->molder_id_) {
            $query->andWhere([PlannedTask::tableName() . '.molder_id' => $this->molder_id_]);
        }
        if ($this->lab_id_) {
            $query->andWhere([PlannedTask::tableName() . '.lab_id' => $this->lab_id_]);
        }

        if ($this->smelter_id_) {
            $query->andWhere([PlannedTask::tableName() . '.smelter_id' => $this->smelter_id_]);
        }
        if ($this->material_id_) {
            $query->andWhere([PlannedTask::tableName() . '.material_id' => $this->material_id_]);
        }
        if ($this->complex_id_) {
            $query->andWhere([PlannedTask::tableName() . '.complex_id' => $this->complex_id_]);
        }
        if ($this->stoves_id_) {
            $query->andWhere([PlannedTask::tableName() . '.stoves_id' => $this->stoves_id_]);
        }
        if($this->filler_id_){
            $query->andWhere([PlannedTasksUsers::tableName() . '.user_id' => $this->filler_id_]);
        }


        if($this->task_number_){
            $query->andWhere([PlannedTask::tableName() . '.task_number' => $this->task_number_]);
        }


        $query->orderBy('id DESC');

        if($this->number_bush_){
            $query->andWhere([PlannedTaskDetail::tableName() . '.number_bush' => $this->number_bush_]);
        }

        $provider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 100,
            ],
            'sort' => false
        ]);

        if (!$this->validate()) {
            return $provider;
        }

        return $provider;
    }

    public static function getColumns(): array
    {
        return [
            'Дата создания',
            'Дата начала',
            'Дата завершения',
            'Время плавки',
            'Номер плавки',
            'Печь',
            'Статус',
            'Мастер',
            'Формовщик',
            'Лаборант',
            'Плавильщик',
            'Заливщики',
            'Материал',
            'Деталь',
            'Количество кустов, шт',
            'Количество деталей в кусте, шт',
            'Мин вес плавки, кг',
            'Температура',
            'Факт загрузки, кг',
        ];
    }
}
