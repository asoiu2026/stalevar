<?php

namespace backend\helpers;

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToMaterial;

class ExcelHelper
{
    // type = 'view', 'excel'
    public static function getDateCreated($model)
    {
        if ($model->date) {
            return $model->date;
        } else {
            return '-';
        }
    }
    public static function getDateStart($model)
    {
        if ($model->dateStart) {
            return substr($model->dateStart, 0, 19);
        } else {
            return '-';
        }
    }


    public static function getTimeSmelt($model)
    {
        if (!$model->dateEnd or !$model->dateStart) {
            return '-';
        }
        $dateStart = new \DateTime(substr($model->dateStart, 0 ,19));
        $dateEnd = new \DateTime(substr($model->dateEnd, 0 ,19));
        $interval = $dateEnd->diff($dateStart);
        return $interval->format('%h ч. %i м.');
    }
    public static function getTaskNumber($model): string
    {
        return $model->task_number ?? '-';
    }
    public static function getMaster($model){
        return $model->master ? ($model->master->username) : '-';
    }
    public static function getAssignee($model){
        return $model->smelter ? ($model->smelter->username) : '-';
    }
    public static function getFiller($model){
        $fillers = [];

        if ($model->filler) {
            foreach ($model->filler as $filler) {
                $fillers[] = $filler->username;
            }
        }

        return implode('; ', $fillers);
    }
    public static function getMolder($model){
        return $model->molder ? ($model->molder->username) : '-';
    }
    public static function getLab($model){
        return $model->lab ? ($model->lab->username) : '-';
    }
    public static function getMaterial($model){
        return $model->material ? ($model->material->name) : '-';
    }
    public static function getDetails($model): string
    {
        $details = [];

        if ($model->taskDetails) {
            foreach ($model->taskDetails as $taskDetail) {
                $detailName = $taskDetail->detail->name ?? '(не задано)';
                $flaskId = $taskDetail->flask_id ?? '-';
                $numberBush = $taskDetail->number_bush ?? '-';

                $details[] = "{$detailName} (Опока: {$flaskId}, Куст: {$numberBush})";
            }
        }

        return implode('; ', $details);
    }

}