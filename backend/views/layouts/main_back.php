<?php
use backend\widgets\SideMenu;
use backend\widgets\Header;
use backend\widgets\Breadcrumbs;
use backend\widgets\Footer;
use backend\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);

?>
<?php $this->beginPage() ?>
<!doctype html>
<html class="no-js" lang="<?= Yii::$app->language ?>">

<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= Html::encode($this->title) ?></title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <link rel="shortcut icon" type="image/x-icon" href="/img/favicon.ico">
    <?php $this->head() ?>
</head>
<body>
    <?php $this->beginBody() ?>

    <!--[if lt IE 8]>
    <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->

    <?= SideMenu::widget(['type' => 'desktop']); ?>

    <!-- Start Welcome area -->
    <div class="all-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="mobile-logo-wrapper">
                    <div class="logo-pro">
                        <a href="/"><img class="main-logo" src="/img/logo/logo.svg" alt="" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area">
            <?= Header::widget(); ?>
            <?= SideMenu::widget(['type' => 'mobile']); ?>
            <?= Breadcrumbs::widget(); ?>
        </div>

        <div class="breadcome-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="product-payment-inner-st">
                            <?=$content;?>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>



    <?php $this->endBody() ?>
</body>

</html>
<?php $this->endPage();