<?php

namespace backend\widgets;

use Yii;

class Sample extends \yii\base\Widget
{
    public $sample;
    public $chemicalElements;
    public $allModels;
    public $int_sample;
    public $model;

    public function init()
    {
        parent::init();
    }

    public function run()
    {
        return $this->render('sample', [
            'sample' => $this->sample,
            'chemicalElements' => $this->chemicalElements,
            'allModels' => $this->allModels,
            'int_sample' => $this->int_sample,
            'model' => $this->model
        ]);
    }

}