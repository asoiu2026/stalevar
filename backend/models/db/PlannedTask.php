<?php

namespace backend\models\db;

use backend\models\BaseModel;
use common\models\User;
use Yii;

class PlannedTask extends BaseModel
{

    const CREATED = 0; // Мастер// создано, присваивается при создании
    const SENT_TO_WORK = 12; // отправлено мастером
    const SENT_FOR_MOLDING = 1; // Мастер //отдал на формовку (Отправлена на формовку)
    const FAIL_AFL = 13; // Формовщик // Неисправность АФЛ

    const FORMING_PROGRESS = 2; // Формовщик // взял в работу (присваивается ид формовщика)
    const FORMING_END = 3; // Формовщик // Окончание формовки
    const FORMING_ERROR = 4; // Формовщик // Ошибка формовки

    const IN_PROGRESS = 5; // Плавильщик // в работе
    const LAB_RESEARCH = 6; // Плавильщик // сдано в лабораторию


    const LAB_COMPLETED_BAD = 7; // проба не принята
    const LAB_COMPLETED_GOOD = 8; // проба принята


    const LAB_ALLOW = 9; // разлив разрешен
    const LAB_ALLOW_WITH_DEVIATION = 14; // разлив разрешен с отклонением
    const DRAINING_IN_MOLDS = 15; // Слив по изложницам



    const STOVE_ERROR = 16; // Неисправность печи


    const FINISHED_SUCCESS = 10; // задача завершена
    const FINISHED_WITH_DEVIATION = 11; // Выпуск с отклонением

    // const SENT = 8; //deprecated // отправлено


    const MAX_BUSH = 10;
    const MIN_BUSH = 1;

    const MIN_WEIGHT = 550;

    public $fillers;

    public static function tableName()
    {
        return 'planned_tasks';
    }

    public function fields()
    {
        return [
            'id',
            'date',
            'complex_id',
            'material_id',
            'master_id',
            'smelter_id',
            'priority',
            'molder_id',
            'lab_id',
            'loading_fact',
            'temperature',
            'status',
            'stoves_id',
            'plan_id',
            'dateStart',
            'dateEnd',
            'mass_modifier',

            'min_weight',
            'count_details_bush',
            'count_bush',

            'status_molding',
            'event_id',
            'is_duplicate',
            'task_number',
            'is_deleted',


        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'date' => 'Дата',
            'material_id' => 'Материал',

            'count_details_bush' => 'Детали',
            'count_bush' => 'Кусты',
            'min_weight' => 'Мин вес',

            'priority' => 'Приоритет',

            'master_id' => 'Мастер',
            'smelter_id' => 'Плавильщик',
            'molder_id' => 'Формовщик',
            'lab_id' => 'Лаборант',
            'stoves_id' => '№ печи',
            'dateStart' => 'Дата начала',
            'dateEnd' => 'Дата завершения',
            'mass_modifier' => 'Масса модификатора',

            'status_molding' => 'Статус формовки',
            'event_id' => 'Событие',
            'is_duplicate' => 'Дубликат',
        ];
    }

    public function rules(): array
    {
        return [

            [[
                'date',
                'complex_id',
                'material_id',
                'master_id',
                'material_id',
                //'fillers'
            ], 'required'],
            [[
                'id',
                'complex_id',
                'material_id',
                'master_id',
                'smelter_id',
                'molder_id',
                'lab_id',
                'status',
                'stoves_id'
            ], 'integer'],
            ['material_id', 'exist', 'targetClass' => Materials::class, 'targetAttribute' => 'id'],
            ['stoves_id', 'exist', 'targetClass' => Stoves::class, 'targetAttribute' => 'id'],
            ['complex_id', 'exist', 'targetClass' => Complexes::class, 'targetAttribute' => 'id'],
            ['master_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['molder_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['lab_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            ['smelter_id', 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
            //[['date'], 'date', 'format' => 'yyyy-mm-dd'],
            //[['dateTime'], 'date', 'format' => 'yyyy-mm-dd hh:ii:ss'],

                /*[
                ['date'],
                'compare',
                'compareValue' => date('Y-m-d'),
                'operator' => '>=',
                'type' => 'date',
             'when' => function ($model) {
                return !Yii::$app->user->can('admin');
            }],
            */
            ['loading_fact', 'double', 'min' => 0],
            [['priority', 'plan_id', 'dateStart', 'dateEnd', 'task_number'], 'safe'],
            ['is_duplicate', 'boolean'],
            //[['fillers'], 'each', 'rule' => ['integer']],
            //[['fillers'], 'validateUsersExist'],
            ['fillers', 'safe']

        ];
    }

    public function validateUsersExist($attribute, $params)
    {
        if (!is_array($this->$attribute)) {
            $this->addError($attribute, 'Значение должно быть массивом.');
            return;
        }

        foreach ($this->$attribute as $userId) {
            if (!\common\models\User::find()->where(['id' => $userId])->exists()) {
                $this->addError($attribute, "Пользователь с ID {$userId} не найден.");
                return;
            }
        }
    }
    public function getMaterial()
    {
        return $this->hasOne(Materials::classname(), ['id' => 'material_id']);
    }

    public function getDetails()
    {
        return $this->hasMany(Details::class, ['id' => 'detail_id'])
            ->viaTable(PlannedTaskDetail::tableName(), ['task_id' => 'id']);
    }

    public function getTaskDetails()
    {
        return $this->hasMany(PlannedTaskDetail::class, ['task_id' => 'id']);
    }

    public function getDetailsWithDuplicates()
    {
        return $this->hasMany(Details::class, ['id' => 'detail_id'])
            ->via('taskDetails'); // а не viaTable
    }


    public function getComplexes()
    {
        return $this->hasOne(Complexes::classname(), ['id' => 'complex_id']);
    }

    public function getStoves()
    {
        return $this->hasOne(Stoves::classname(), ['id' => 'stoves_id']);
    }

    public function getMaster()
    {
        return $this->hasOne(User::classname(), ['id' => 'master_id']);
    }

    public function getSmelter()
    {
        return $this->hasOne(User::classname(), ['id' => 'smelter_id']);
    }
    public function getMolder()
    {
        return $this->hasOne(User::classname(), ['id' => 'molder_id']);
    }

    public function getLab()
    {
        return $this->hasOne(User::classname(), ['id' => 'lab_id']);
    }
    public function getFiller(){

        return $this->hasMany(User::classname(), ['id' => 'user_id'])
            ->viaTable(PlannedTasksUsers::tableName(), ['task_id' => 'id']);
    }
    public function afterSave($insert, $changedAttributes)
    {

        /*
        if($this->fillers){
            PlannedTasksUsers::deleteAll(['task_id' => $this->id]);
            foreach ($this->fillers as $filler) {
                $model = new PlannedTasksUsers();
                $model->task_id = $this->id;
                $model->user_id = $filler;
                $model->role = 'filler';
                $model->save();
            }
        }
        */


        return parent::afterSave($insert, $changedAttributes);
    }

    /*
    public function afterSave($insert, $changedAttributes)
    {
        //if ($insert) {
        //    $this->stoves_id = Stoves::find()->select('id')->where(['complex_id' => $this->complex_id])->scalar();
        //    $this->save();
        //}
    }
    */

    public static function getStatuses($status): string
    {

        return match ($status) {
            self::CREATED => 'Создано',
            self::IN_PROGRESS => 'В работе',
            self::LAB_RESEARCH => 'Сдано в лабораторию',
            self::LAB_COMPLETED_BAD => 'Проба не принята',
            self::LAB_COMPLETED_GOOD => 'Проба принята',
            self::LAB_ALLOW_WITH_DEVIATION => 'Разлив разрешен с отклонением',
            self::LAB_ALLOW => 'Разлив разрешен',
            self::FINISHED_SUCCESS => 'Задача выполнена',
            self::FINISHED_WITH_DEVIATION => 'Выпуск с отклонением',
            self::SENT_FOR_MOLDING => 'Отправлена на формовку',
            self::FORMING_PROGRESS => 'Идет формовка',
            self::FORMING_END => 'Формовка окончена',
            self::FORMING_ERROR => 'Ошибка формовки',
            self::SENT_TO_WORK => 'Отправлено в работу',
            self::FAIL_AFL => 'Неисправность АФЛ',
            self::DRAINING_IN_MOLDS => 'Слив по изложницам',
            self::STOVE_ERROR => 'Неисправность печи',
        };
    }

    public static function getLabels($status): string
    {

        return match ($status) {
            self::CREATED, self::SENT_FOR_MOLDING, self::SENT_TO_WORK => 'primary',
            self::IN_PROGRESS, self::FORMING_PROGRESS, self::LAB_ALLOW_WITH_DEVIATION => 'dark',
            self::LAB_RESEARCH => 'secondary',
            //self::LAB_COMPLETED_BAD => 'warning',
            self::LAB_COMPLETED_GOOD => 'info',
            self::FINISHED_SUCCESS, self::LAB_ALLOW, self::FORMING_END => 'success',
            self::FINISHED_WITH_DEVIATION, self::FORMING_ERROR, self::LAB_COMPLETED_BAD, self::FAIL_AFL, self::DRAINING_IN_MOLDS, self::STOVE_ERROR => 'danger',
        };
    }

    public static function getNeedWeight(float $min_weight, float $percent): float
    {
        $c = $min_weight * (100/ (100-$percent));
        return number_format($c, 3, '.', '');
    }

    public function modelName(): string
    {
        return "Задача $this->date. Комплекс $this->complex_id";
    }

    public static function getStatusesList(): array
    {
        return [
            self::CREATED => 'Создано',
            self::IN_PROGRESS => 'В работе',
            self::LAB_RESEARCH => 'Сдано в лабораторию',
            self::LAB_COMPLETED_BAD => 'Проба не принята',
            self::LAB_COMPLETED_GOOD => 'Проба принята',
            self::LAB_ALLOW_WITH_DEVIATION => 'Разлив разрешен c отклонением',
            self::LAB_ALLOW => 'Разлив разрешен',
            self::FINISHED_SUCCESS => 'Задача выполнена',
            self::FINISHED_WITH_DEVIATION => 'Выпуск с отклонением',
            self::FORMING_PROGRESS => 'Идет формовка',
            self::FORMING_END => 'Формовка закончена',
            self::SENT_TO_WORK => 'Отправлено в работу',
            self::FAIL_AFL => 'Неисправность АФЛ',
            self::DRAINING_IN_MOLDS => 'Слив по изложницам',
            self::STOVE_ERROR => 'Неисправность печи',

        ];
    }

    public static function getNumber($id): string
    {

        //if(Yii::$app->request->get('test')){

            $task = PlannedTask::find()->where(['id' => $id])->one();

            $stove = $task->stoves_id ?? '*';

            $task_number = $task->task_number ?? '*';

            $sample_count = Samples::find()->select('id')
                ->where(['task_id' => $task->id])
                ->count() ?? 0;

            $sample = $sample_count == 0 ? '*' : $sample_count;

            //print_r($stove. '-'. $task_number.'-'. $sample);
            //exit;

            return $stove. '-'. $task_number.'-'. $sample;
        //}

        $task = PlannedTask::findOne($id);

        if ($task->task_number) {

            $sample = Samples::find()->select('name')
                ->where(['task_id' => $task->id])
                ->orderBy(['id' => SORT_DESC])
                ->scalar();

            if ($sample) {
                return $sample;
            } else {
                return $task->stoves_id . '-' . $task->task_number . '-*';
            }

        }

        return '-';

    }

    public static function isEndStatus($model): bool
    {
        // проверка на конечный статус
        if(in_array($model->status, [
            PlannedTask::FINISHED_SUCCESS,
            PlannedTask::FINISHED_WITH_DEVIATION,
            PlannedTask::STOVE_ERROR,
            PlannedTask::DRAINING_IN_MOLDS,
            PlannedTask::FAIL_AFL
        ])){
            return true;
        }
        return false;
    }

}
