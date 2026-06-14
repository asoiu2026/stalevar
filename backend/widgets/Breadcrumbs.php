<?php

namespace backend\widgets;

use Yii;

class Breadcrumbs extends \yii\base\Widget
{
    public function init()
    {
        parent::init();
    }

    public function run()
    {



        return $this->render('breadcrumbs', []);
    }

}