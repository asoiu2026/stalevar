<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{

    public function init()
    {
        parent::init();

       // \Yii::$app->assetManager->bundles['yii\\bootstrap\\BootstrapAsset'] = ['js' => []];
       // \Yii::$app->assetManager->bundles['yii\\bootstrap\\BootstrapPluginAsset'] = ['css' => [], 'js' => []];
    }

    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        '/mkat/filepond/filepond.css',
        '/mkat/FA6PRO/css/all.css',

        '/mkat/filepond/plugins/filepond-plugin-image-preview.css',
        '/mkat/filepond/plugins/filepond-plugin-file-poster.css',
        '/mkat/filepond/plugins/filepond-plugin-image-edit.css',
        '/mkat/swal/swal.css',

        '/mkat/recorder/AVRecorder/av-recorder.css',
        '/mkat/recorder/AVRecorder/loader.css',

        '/mkat/style.css',
    ];

    public $js = [
        '/mkat/js/popper.min.js',

        'https://cdn.jsdelivr.net/npm/chart.js',
       // 'https://www.chartjs.org/samples/2.9.4/utils.js',

        '/mkat/js/bootstrap.min.js',
        '/mkat/slideout/slideout.js',
        '/mkat/swal/swal.js',
        '/mkat/filepond/plugins/filepond-plugin-file-validate-size.js',
        '/mkat/filepond/plugins/filepond-plugin-file-validate-type.js',
        '/mkat/filepond/plugins/filepond-plugin-image-preview.js',
        '/mkat/filepond/plugins/filepond-plugin-file-poster.js',
        '/mkat/filepond/plugins/filepond-plugin-image-exif-orientation.js',
        '/mkat/filepond/plugins/filepond-plugin-image-crop.js',
        '/mkat/filepond/plugins/filepond-plugin-image-resize.js',
        '/mkat/filepond/plugins/filepond-plugin-image-transform.js',
        '/mkat/filepond/plugins/filepond-plugin-image-edit.js',

        '/mkat/recorder/recorderJs/recorder.js',
        '/mkat/recorder/AVRecorder/av-recorder-api.js',
        '/mkat/recorder/AVRecorder/av-recorder-html5.js',
        '/mkat/recorder/AVRecorder/av-recorder.js',

        '/mkat/filepond/filepond.js',
        '/mkat/main.js',
    ];


    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}
