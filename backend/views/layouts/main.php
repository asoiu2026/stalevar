<?php
use backend\widgets\SideMenu;
use backend\widgets\Header;
use backend\widgets\Breadcrumbs;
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
        <meta http-equiv="Cache-control" content="max-age=0">
        <title><?= Html::encode($this->title) ?></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php $this->registerCsrfMetaTags() ?>
        <link rel="shortcut icon" type="image/x-icon" href="/img/favicon.ico">
        <?php $this->head() ?>
    </head>
<body>
    <?php $this->beginBody() ?>

    <nav id="menu">
        <header class="side-menu-container">
            <section class="menu-header only-desktop-sm">
                <h2>ООО "ЭМ-Кат" → Сталевар</h2>
            </section>
            <section>
                <?= SideMenu::widget(['type' => 'left']); ?>
            </section>
        </header>
    </nav>
    <div id="panel">

        <?= Header::widget(); ?>

        <div class="<?=$this->params['container_class']; ?>">

            <?= Breadcrumbs::widget(); ?>

            <div class="card">
                <div class="card-body">
                    <?= $content;?>
                </div>
            </div>

        </div>

    </div>

    <?php $this->endBody() ?>

</body>

</html>
<?php $this->endPage();