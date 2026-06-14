<?php

namespace backend\widgets;

use backend\helpers\CommonHelper;
use backend\models\db\Materials;
use backend\models\db\Modifiers;
use backend\models\db\PlannedTaskModifier;
use backend\models\db\Samples;
use Yii;

class ModifierWidget extends \yii\base\Widget
{

    public $model;

    public function init()
    {
        parent::init();
    }

    public function run()
    {

        $model = $this->model;
        $id = $model->id;

        list($allModels, $chemicalElements) = CommonHelper::getParams($model->material_id);

        $sampleRecord = Samples::find()
            ->where(['task_id' => $id])
            ->orderBy(['id' => SORT_DESC])
            ->one();

        if (!$model->loading_fact) return 'Не установлен факт загрузки';
        if (!$sampleRecord) return 'Нет результатов анализа спектрометра';

        $stove_number = preg_replace('/[^0-9]/', '', $model->stoves->name);

        $chemicalElementsToSpectrometer = [];
        $chemicalElementsToSpectrometer[$sampleRecord->id]['id'] = $stove_number . '-' . str_pad($model->id, 5, '0', STR_PAD_LEFT) . '-' . $sampleRecord->id;
        $chemicalElementsToSpectrometer[$sampleRecord->id]['data'] = Samples::getChemicalElements($sampleRecord->id);

        $modifiers = Modifiers::find()->all();

        $sample_id = array_key_first($chemicalElementsToSpectrometer);
        $sample = $chemicalElementsToSpectrometer[$sample_id];

        $preparedModifiers = PlannedTaskModifier::find()
            ->where(['task_id' => $id])
            ->orderBy(['datetime' => SORT_DESC])
            ->one();

        return $this->render('modifier', [
            'sample' => $sample,
            'sample_id' => $sample_id,
            'chemicalElements' => $chemicalElements,
            'allModels' => $allModels,
            'model' => $model,
            'modifiers' => $modifiers,
            'preparedModifiers' => $preparedModifiers,
            'total_mass' => $model->loading_fact,
            'block_title' => 'Химический состав плавки',
        ]);
    }

}