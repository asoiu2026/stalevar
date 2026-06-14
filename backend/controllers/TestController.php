<?php

namespace backend\controllers;

use backend\assets\AppAsset;
use backend\helpers\ModificatorHelper;
use backend\models\db\ChemicalElements;
use backend\models\db\Details;
use backend\models\db\Modifiers;
use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

class TestController extends SiteController
{


    public function beforeAction($action)
    {
        if (in_array($action->id, ['record'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'interfaces', 'record', 't'],
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'interfaces', 'record', 't'],
                        'roles' => ['*', 'admin', 'master', 'controller', 'smelter'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {

        $test = Yii::$app->params['details'];
        print_r($test);
        exit;

        /*
        $modificator = new ModificatorHelper();

        $modificator->set("material_norm", [
            "C" => ["min" => 0.05, "max" => 0.1],
            "Mn" => ["min" => 0.2, "max" => 0.35],
            "Cr" => ["min" => 0.05, "max" => 0.25],
            "Si" => ["min" => 0.1, "max" => 0.2],
            "Cu" => ["min" => 0.08, "max" => 0.09],
            "Ti" => ["min" => 0.1, "max" => 0.2],
            "Co" => ["min" => 0.08, "max" => 0.09]
        ]);

        $modificator->set("material_fact", [
            "C" => 0.05,
            "Mn" => 0.19,
            "Cr" => 0.03,
            "Si" => 0.25,
            "Cu" => 0.05,
            "Ti" => 0.19,
            "Co" => 0.2
        ]);

        $modificator->set("material_mass", 500);

        $modificator->set("modifier", [
            "C"  => ["min" => 0.01, "max" => 0.02],
            "Mn" => ["min" => 0.3, "max" => 0.4],
            "Cr" => ["min" => 0.05, "max" => 0],
            "Si" => ["min" => 13, "max" => 0],
            "Ni" => ["min" => 5, "max" => 0.05],
            "S"  => ["min" => 7, "max" => 0],
            "Cu" => ["min" => 0.08, "max" => 0.09]
        ]);

        $modificator->set("modifier_method", "average");
        $modificator->set("target_method", "mean");


        $modificator->set("element_to_control", "Mn");


        $prediction = $modificator->calculate();

        print_r($prediction);

        exit;
        */

        $this->view->registerCssFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder.css?x='.rand()), ['depends' => AppAsset::className()]);


        $this->view->registerCssFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/loader.css?x='.rand()), ['depends' => AppAsset::className()]);

        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/recorderJs/recorder.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder-api.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder-html5.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder.js?x='.rand()), ['depends' => AppAsset::className()]);


        //$this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/websocket.js?x='.rand()), ['depends' => AppAsset::className()]);

        //return $this->render('index');
        return $this->render('index');
    }

    public function actionInterfaces()
    {


        return $this->render('interfaces');

    }

    public function actionRecord()
    {

        //header('Content-Type: application/json');

        $fileName = null;
        $content = null;

        //$mime_type = 'audio/ogg';
      //  $mime_type = $_POST['mimeType'];

        $mime_type = Yii::$app->request->post('mimeType');

        $ext = ".webm";
        if($mime_type == "audio/ogg"){
            $ext = ".mp3";
        }


        $uploadDir = getcwd() . "/uploads";
        $newFileName = date('Ymd-His') . "_" . rand(100,999) . $ext;
        $url = "/uploads/" . $newFileName;



        if (isset($_FILES['mediaBlob'])){
            $fileName = $_POST['fileName'];
            //get the file contents
            $content = file_get_contents($_FILES['mediaBlob']['tmp_name']);
        }else{
            echo json_encode(["returnCode"=>1,"returnCodeDescription"=>"No media found.","data"=>[]]);
        }

        // write the contents to the target dir
        $fh = fopen($uploadDir . '/' . $newFileName, 'w') or die("can't open file");
        fwrite($fh, $content);
        fclose($fh);

        echo json_encode(['data'=>['mediaBlob'=>base64_encode($content),'fileUrl'=>$url], 'returnCode'=>0,'returnCodeDescription'=>"Success!"]);

        exit;
        return;
    }

    public function actionT()
    {

        $this->view->registerCssFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder.css?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerCssFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/loader.css?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/recorderJs/recorder.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder-api.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder-html5.js?x='.rand()), ['depends' => AppAsset::className()]);
        $this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/AVRecorder/av-recorder.js?x='.rand()), ['depends' => AppAsset::className()]);


        //$this->view->registerJsFile(Yii::getAlias('@web/mkat/recorder/websocket.js?x='.rand()), ['depends' => AppAsset::className()]);
        //return $this->render('index');

        return $this->render('index');
    }


}
