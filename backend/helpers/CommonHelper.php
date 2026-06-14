<?php

namespace backend\helpers;

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToMaterial;

class CommonHelper
{
    public static function getParams($material_id): array
    {

        $chemicalElements = ChemicalElements::find()->all();

        $allModels = [];

        foreach ($chemicalElements as $chemicalElement) {

            $chemicalElementsToMaterial = ChemicalElementsToMaterial::find()
                ->where(['material_id' => $material_id, 'element_id' => $chemicalElement->id])
                ->one();

            $allModels[$chemicalElement->id] = [
                'min' => $chemicalElementsToMaterial->min ?? null,
                'max' => $chemicalElementsToMaterial->max ?? null,
            ];


        }

        return [$allModels, $chemicalElements];

    }

    public static function getNeedWeight(float $min_weight, float $percent): float
    {
        /*
        A - Минимальный вес плавки
        B - % угара (берется из справочника сталей)
        C - Необходимо загрузить металла кг.
        C = (B / 100) x A + A
        */

        return round(($percent / 100) * $min_weight + $min_weight, 4);

    }



}