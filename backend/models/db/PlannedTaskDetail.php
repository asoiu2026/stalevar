<?php

namespace backend\models\db;

use backend\models\BaseModel;
use yii\db\ActiveQuery;

class PlannedTaskDetail extends BaseModel
{
    const MAX_WEIGHT = 550;
    const MAX_BUSH = 10;

    // Определяем сценарии
    const SCENARIO_MASTER = 'master';
    const SCENARIO_MOLDER = 'molder';
    const SCENARIO_ADMIN = 'admin';


    public $number_details;

    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'planned_task_detail';
    }
    public function attributes(): array
    {
        return array_merge(parent::attributes(), ['number_details']);
    }
    public function fields(): array
    {
        return [
            'id',
            'task_id',
            'detail_id',
            'flask_id',
            'number_bush', // Номер куста для лаборатории
            'status',
            'number_details',
        ];
    }

    public function rules(): array
    {
        return [
            [['task_id', 'detail_id', 'status', 'flask_id'], 'integer'],
            ['detail_id', 'exist', 'targetClass' => Details::class, 'targetAttribute' => 'id'],
            ['task_id', 'exist', 'targetClass' => PlannedTask::class, 'targetAttribute' => 'id'],
            ['flask_id', 'exist', 'targetClass' => Flasks::class, 'targetAttribute' => 'id'],
            ['number_bush', 'string', 'min' => 1],
            ['number_bush', 'required', 'on' => self::SCENARIO_MOLDER],
            ['detail_id', 'countBush'], // Валидатор countBush используется во всех сценариях
            // Валидатор checkMass только для мастера
            ['detail_id', 'checkMass', 'on' => self::SCENARIO_MASTER],

            ['number_bush', 'checkBushNumber', 'on' => self::SCENARIO_MOLDER],
            ['flask_id', 'checkFlask', 'on' => self::SCENARIO_MOLDER],
            ['number_details', 'integer', 'min' => 1, 'message' => 'Количество должно быть не меньше 1'],
            [['number_details'], 'safe'], // Делаем `count` безопасным для загрузки
        ];
    }

    public function scenarios(): array
    {
        $scenarios = parent::scenarios();
        $scenarios[self::SCENARIO_ADMIN] = ['task_id', 'detail_id', 'status', 'flask_id', 'number_bush', 'checkMass'];
        $scenarios[self::SCENARIO_MASTER] = ['task_id', 'detail_id', 'status', 'flask_id', 'number_bush', 'checkMass'];
        $scenarios[self::SCENARIO_MOLDER] = ['task_id', 'detail_id', 'status', 'flask_id', 'number_bush']; // Без checkMass
        return $scenarios;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($this->scenario != self::SCENARIO_ADMIN) {
            $this->recount();
        }

    }

    public function getDetail(): ActiveQuery
    {
        return $this->hasOne(Details::class, ['id' => 'detail_id']);
    }

    public function getFlasks(): ActiveQuery
    {
        return $this->hasOne(Flasks::class, ['id' => 'flask_id']);
    }

    public function checkMass($attribute, $params)
    {
        $items = PlannedTaskDetail::find()
            ->with('detail')
            ->where(['task_id' => $this->task_id])
            ->andWhere(['status' => Flasks::STATUS_SUCCESS])
            ->all();
        $m = 0;
        $count = 0;
        foreach ($items as $item) {
            $m += $item->detail->weight;
            $count += 1 / $item->detail->slot_flask;
        }

        $detail = Details::find()->where(['id' => $this->detail_id])->one();
        $count += 1 / $detail->slot_flask;

        if ($count > self::MAX_BUSH) {
            $this->addError('detail_id', 'Кусты не помещаются в ' . self::MAX_BUSH . ' опок');
        }

        $newDetail = Details::find()->where(['id' => $this->detail_id])->one();
        if (($m + $newDetail->weight) > self::MAX_WEIGHT) {
            $this->addError('detail_id', 'Общая масса превышает ' . self::MAX_WEIGHT . ' кг.');
        }
    }

    public function countBush($attribute, $params)
    {
        // Логика для подсчёта кустов (если требуется)
    }

    public function checkBushNumber ($attribute, $params)
    {

        $name = $this->{$attribute};

        $task = PlannedTask::find()->where(['id' => $this->task_id])->one();

        $detailsCount = PlannedTaskDetail::find()
            ->select(['planned_task_detail.*', 'planned_tasks.date'])
            ->leftJoin('planned_tasks', 'planned_task_detail.task_id = planned_tasks.id')
            ->where(["date_part('month', date)" => date("m", strtotime($task->date))])
            ->andWhere(["date_part('year', date)" => date("Y", strtotime($task->date))])
            ->andWhere(['number_bush' => $name])
            ->andWhere(['<>', 'planned_task_detail.id', $this->id])
            ->count();

        if ($detailsCount) {
            $this->addError($attribute, 'Деталь с таким именем существует в данном месяце');
        }

    }

    public function checkFlask ($attribute, $params)
    {

        $flask_id = $this->flask_id;

        $detail = PlannedTaskDetail::find()->where(['id' => $this->id])->one();

        if ($detail->flask_id == $flask_id ) {
            return true;
        }

        $flask = Flasks::find()
            ->where(['id' => $flask_id])
            ->andWhere(['status' => Flasks::STATUS_SUCCESS])
            ->one();

        if (!$flask) {
            $this->addError($attribute, 'Не найдено доступной опоки');
        }

        $detail = Details::find()->where(['id' => $this->detail_id])->one();

        $slotSize = 1 / $detail->slot_flask;

        $slots = PlannedTaskDetail::find()
            ->select('details.slot_flask')
            ->leftJoin('details', 'planned_task_detail.detail_id = details.id')
            ->where(['=', 'task_id', $this->task_id])
            ->andWhere(['=', 'flask_id', $this->flask_id])
            ->column();

        $slotNeeded = $slotSize;
        foreach ($slots as $slot) {
            $slotNeeded += 1/$slot;
        }

        if ($slotNeeded > 1) {
            $this->addError($attribute, 'Деталь не помещается в эту опоку');
        }


    }

    public function modelName(): string
    {
        return $this->detail->name;
    }

    public function beforeDelete()
    {
        parent::beforeDelete();
        $this->recount();
    }

    public function recount()
    {
        $task = PlannedTask::find()->where(['id' => $this->task_id])->one();
        if ($task) {
            $details = PlannedTaskDetail::find()
                ->with('detail')
                ->where(['task_id' => $this->task_id])
                ->all();

            $min_weight = 0;
            $count_details = 0;
            $count_bush = 0;

            foreach ($details as $detail) {
                $min_weight += $detail->detail->weight;
                $count_details += $detail->detail->number_details;
                $count_bush += 1;
            }

            $task->min_weight = $min_weight;
            $task->count_details_bush = $count_details;
            $task->count_bush = $count_bush;

            $task->save();
        }

    }
}

