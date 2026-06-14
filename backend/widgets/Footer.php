<?php

namespace backend\widgets;

use Yii;

class Footer extends \yii\base\Widget
{
    public $type;

    public function init()
    {
        parent::init();
    }

    public function run()
    {



        return $this->render('footer', []);
    }

}