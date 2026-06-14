<?php

namespace backend\models\db;

use backend\models\BaseModel;
use yii\db\ActiveRecord;

class Samples extends BaseModel
{
    const NEW = 0; // создано
    const APPROVED = 1; // проба принята
    const DECLINE = 1; // проба не принята


    public static function getDb()
    {
        return \Yii::$app->db;
    }

    public static function tableName(): string
    {
        return 'samples';
    }

    public function fields(): array
    {
        return [
            'id',
            'name',
            '_id',
            'task_id',
            'file_id',
            'widget_cache',
            'is_final',
            'is_mech',
        ];
    }

    public function rules(): array
    {
        return [
            [['id', '_id', 'task_id', 'file_id', 'is_final', 'is_mech'], 'integer'],
            [['name', 'widget_cache'], 'string'],
        ];
    }

    public static function getStatuses($status): string
    {
        return match ($status) {
            self::NEW => 'Создано',
            self::APPROVED => 'Проба принята',
            self::DECLINE => 'Проба не принята',
        };
    }

    public static function getLabels($status): string
    {
        return match ($status) {
            self::NEW => 'primary',
            self::APPROVED => 'success',
            self::DECLINE => 'danger',
        };
    }

    public static function getChemicalElements($id): array
    {
        $chemicalElementsToMaterial = ChemicalElementsToSpectrometer::find()
            ->with('element')
            ->where(['sample_id' => $id])
            ->all();

        $data = [];

        foreach ($chemicalElementsToMaterial as $chemicalElement) {
            $data[$chemicalElement->element_id] = $chemicalElement->value;
        }

        return $data;
    }

    public function getTask()
    {
        return $this->hasOne(PlannedTask::classname(), ['id' => 'task_id']);
    }

    public function modelName(): string
    {

        return "Проба ".$this->name;
    }

}
