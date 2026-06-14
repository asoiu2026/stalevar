<ul class="header-menu">

    <?php
    /* @var $menu */
    /* @var $controller */
    /* @var $action */

    use backend\widgets\SideMenu;

    foreach ($menu as $key => $item) {
        if(!SideMenu::checkAccess($item['roles'])){
            continue;
        }


        ?>
        <? if (isset($item['action'])) { ?>
            <li class="main-menu"><a href="<?=$item['link'];?>" class="<? if ($controller == $item['controller']) { ?>active<? } ?>"><i class="<?= $item['icon']; ?>"></i><?=$item['title'];?></a></li>
        <? } else { ?>
            <li class="main-menu has-child">
                <a class="<?
                if (is_array($item['controller'])) {
                    if (in_array($controller, $item['controller'])) {
                        echo 'active';
                    }
                } else {
                    if ($controller == $item['controller']) {
                        echo 'active';
                    }
                }
                ?>
                " data-toggle="collapse" data-target="#menu<?=$key;?>" href="#"><i class="<?= $item['icon']; ?>"></i> <?=$item['title'];?></a>
                <ul class="child-navigation">
                    <? foreach ($item['subitems'] as $subitem) { ?>

                        <?
                            if (isset($subitem['roles'])) {
                                if(!SideMenu::checkAccess($subitem['roles'])){
                                    continue;
                                }
                            }
                        ?>

                        <li><a href="<?=$subitem['link']?>"><?=$subitem['caption']?></a></li>
                    <? } ?>
                </ul>
            </li>
        <? } ?>
    <?php } ?>

    <li class="w-100 profile-menu">
        <a href="/profile/">

            <i class="fa fa-user"></i>
            <?=Yii::$app->user->identity->username;?>

            <?php
                $roleName = \Yii::$app->authManager->getRole(
                    array_key_first(\Yii::$app->authManager->getRolesByUser(Yii::$app->user->identity->id))
                );
            ?>

            (<? print_r($roleName->description);?>)
        </a>
    </li>

</ul>


