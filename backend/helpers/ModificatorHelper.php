<?php

namespace backend\helpers;

use backend\models\db\Materials;
use backend\models\db\Modifiers;
use backend\models\db\PlannedTask;
use backend\models\db\Samples;
use yii\helpers\ArrayHelper;

class ModificatorHelper
{
    public $material_norm;
    public $material_fact;
    public $loss_of_material;
    public $material_mass;
    public $modifier;
    public $modifier_method;
    public $target_method;
    public $element_to_control;

    function __construct() {

    }

    public function set($parameter, $value)
    {
        $this->{$parameter} = $value;
    }

    public static function prepareData ($post)
    {

        $modelTask = PlannedTask::find()->where(['id' => $post['task_id']])->one();

        list($material_norm, $chemicalElements) = CommonHelper::getParams($modelTask->material_id);

        $material = Materials::find()->where(['id' => $modelTask->material_id])->one();

        $chemicalElementsArray = ArrayHelper::map($chemicalElements, 'id', 'name');
        $chemicalElementsArrayReverse = ArrayHelper::map($chemicalElements, 'name', 'id');

        $material_norm_list = [];
        foreach ($material_norm as $el => $norm) {
            if ($norm['min'] !== null && $norm['max'] !== null) {
                $material_norm_list[$chemicalElementsArray[$el]] = [
                    'min' => $norm['min'],
                    'max' => $norm['max'],
                ];
            }
        }

        if (ctype_digit($post['sample_id'])) {
            $sample = Samples::getChemicalElements($post['sample_id']);
            // Array ( [2] => 0.159 [4] => 1.844 [5] => 0.043 [1] => 0.09 [3] => 0.286 )
        } else {
            $sampleData = $post['sample_id'];
            $sample = [];

            // Array ( [Si] => Array ( [fact] => 0.159 [predict] => 0.36 [norm_min] => 0.2 [norm_max] => 0.52 [is_norm] => false [is_norm_predict] => true ) [Cr] => Array ( [fact] => 1.844 [predict] => 1.4719289340101525 [norm_min] => 0 [norm_max] => 0.3 [is_norm] => false [is_norm_predict] => false ) [Ni] => Array ( [fact] => 0.043 [predict] => 0.28345177664974613 [norm_min] => 0 [norm_max] => 0.3 [is_norm] => true [is_norm_predict] => true ) [C] => Array ( [fact] => 0.09 [predict] => 0.3144670050761421 [norm_min] => 0.17 [norm_max] => 0.25 [is_norm] => false [is_norm_predict] => false ) [Mn] => Array ( [fact] => 0.286 [predict] => 0.4438071065989847 [norm_min] => 0.45 [norm_max] => 0.9 [is_norm] => false [is_norm_predict] => false ) )
            foreach ($sampleData as $el => $data) {
                $sample[$chemicalElementsArrayReverse[$el]] = $data['predict'];
            }

        }

        $material_fact = [];
        foreach ($sample as $el => $val) {
            if (isset($material_norm_list[$chemicalElementsArray[$el]])) {
                $material_fact[$chemicalElementsArray[$el]] = $val;
            }
        }

        $modifier = Modifiers::getChemicalElements($post['modifier_id']);

        $modifier_data = [];
        foreach ($modifier as $el => $val) {
            if (isset($material_norm_list[$chemicalElementsArray[$el]])) {
                $modifier_data[$chemicalElementsArray[$el]]['min'] = $val['min'];
                $modifier_data[$chemicalElementsArray[$el]]['max'] = $val['max'];
                $modifier_data[$chemicalElementsArray[$el]]['loss'] = $val['loss'];
            }
        }

        return [$material_norm, $chemicalElements, $material_norm_list, $material_fact, $modifier_data, $post['mass'], $material->percentage_of_carbon_monoxide];

    }

    public function calculate()
    {

        $loss_of_material = $this->loss_of_material;
        $Element_to_control = $this->element_to_control;

        if ($this->target_method == "mean") {
            $targetPercentageOfControllElement = ($this->material_norm[$Element_to_control]['min'] + $this->material_norm[$Element_to_control]['max']) / 2;
        } else if ($this->target_method == "min") {
            $targetPercentageOfControllElement = ($this->material_norm[$Element_to_control]['min']);
        }

        if (!isset($this->modifier[$Element_to_control])) {
            return [
                'success' => false,
                'response' => 'Значение недостижимо'
            ];
        }

        // учет % угара по элементу модификатора
        $pure_modifier_k = (100 - $this->modifier[$Element_to_control]['loss']) / 100;

        if ($this->modifier_method == "average") {
            $element_in_modifier_percent = $pure_modifier_k * ($this->modifier[$Element_to_control]['min'] + $this->modifier[$Element_to_control]['max']) / 2 ;
        } else if ($this->modifier_method == "min") {
            $element_in_modifier_percent = $pure_modifier_k * ($this->modifier[$Element_to_control]['min']);
        }

        if (($element_in_modifier_percent - $targetPercentageOfControllElement) <= 0) {
            return [
                'success' => false,
                'response' => 'Значение недостижимо'
            ];
        }

        // учет % угара по материалу
        $pure_material_k = 1; // (100 - $loss_of_material) / 100;

        $mass_of_modificator = ( $pure_material_k * $this->material_mass * ($targetPercentageOfControllElement - $this->material_fact[$Element_to_control]) )
            / ($element_in_modifier_percent - $targetPercentageOfControllElement);


        $modifierData = [];

        foreach ($this->material_fact as $element => $fact) {

            $norm_min = $this->material_norm[$element]['min'];
            $norm_max = $this->material_norm[$element]['max'];

            if ($fact >= $norm_min && $fact <= $norm_max) {
                $is_norm = true;
            } else {
                $is_norm = false;
            }

            //////
            $pure_modifier_k = (100 - ($this->modifier[$element]['loss']??0)) / 100;

            if ($this->modifier_method == "average") {
                $element_in_modifier_percent = $pure_modifier_k * (($this->modifier[$element]['min']??0) + ($this->modifier[$element]['max']??0)) / 2;
            } else if ($this->modifier_method == "min") {
                $element_in_modifier_percent = $pure_modifier_k * ($this->modifier[$element]['min']??0);
            }
            //////

            $elementPredict = ($this->material_fact[$element] * $this->material_mass * $pure_material_k + $element_in_modifier_percent * $mass_of_modificator)
                / ($pure_material_k * $this->material_mass + $mass_of_modificator);

            if ($elementPredict >= $norm_min && $elementPredict <= $norm_max) {
                $is_norm_predict = true;
            } else {
                $is_norm_predict = false;
            }

            $modifierData[$element] = [
                'fact' => $fact,
                'predict' => $elementPredict,
                'formula' => "( ".$pure_material_k." * ".$this->material_mass." * (".$targetPercentageOfControllElement." - ".$this->material_fact[$Element_to_control].") )
                    / (".$element_in_modifier_percent." - ".$targetPercentageOfControllElement.")",
                'norm_min' => $norm_min,
                'norm_max' => $norm_max,
                'is_norm' => $is_norm,
                'is_norm_predict' => $is_norm_predict
            ];

        }


        return [
            'success' => true,
            'data' => [
                'modifier_mass' => $mass_of_modificator,
                'result' => $modifierData
            ]
        ];

    }


}