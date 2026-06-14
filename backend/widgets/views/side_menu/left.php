<?php
use backend\widgets\SideMenu;
?>
<div class='dashboard'>
    <div class="dashboard-nav">
        <!--
        <header>
            <div class="menu-header-title"></div>
        </header>
        -->

        <nav class="dashboard-nav-list">

            <?php
            /* @var $menu */
            /* @var $controller */
            /* @var $action */


            foreach ($menu as $item) {
                if(!SideMenu::checkAccess($item['roles'])){
                    continue;
                }

                ?>
                <? if (isset($item['action'])) { ?>

                    <a href="<?= $item['link'] ?>"
                       class="dashboard-nav-item <? if ($controller == $item['controller']) { ?>active<? } ?>">
                        <i class="<?= $item['icon']; ?>"></i> <?= $item['title']; ?>
                    </a>

                <? } else { ?>

                    <div class="dashboard-nav-dropdown
                        <?
                        if (is_array($item['controller'])) {
                            if (in_array($controller, $item['controller'])) {
                                echo 'show';
                            }
                        } else {
                            if ($controller == $item['controller']) {
                                echo 'show';
                            }
                        }
                        ?>">
                        <a href="#" class="dashboard-nav-item dashboard-nav-dropdown-toggle">
                            <i class="<?= $item['icon']; ?>"></i>
                            <?= $item['title']; ?>
                        </a>
                        <div class='dashboard-nav-dropdown-menu'>
                            <? foreach ($item['subitems'] as $subitem) { ?>

                                <?
                                    if (isset($subitem['roles'])) {
                                        if(!SideMenu::checkAccess($subitem['roles'])){
                                            continue;
                                        }
                                    }
                                ?>

                                <a href="<?= $subitem['link'] ?>"
                                   class="dashboard-nav-dropdown-item <? if (($controller == $subitem['controller']) && ($action == $subitem['action'])) { ?> active<? } ?>">
                                    <?= $subitem['caption'] ?>
                                </a>
                            <? } ?>
                        </div>
                    </div>

                <? } ?>

            <?php } ?>

            <div class="nav-item-divider"></div>
            <a href="/site/logout" class="dashboard-nav-item"><i class="fas fa-sign-out-alt"></i> Выйти </a>

            <!--
            <div class="nav-item-divider"></div>
            <img src="/MRSU.png" alt="" />
            <p class="text-center">Сделано в лаборатории <br /> искусственного интеллекта</p>
            --->

        </nav>
    </div>
</div>