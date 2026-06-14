<nav aria-label="breadcrumb" class="mt-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Главная</a></li>

        <? if (isset($this->params['breadcrumbs'])) { ?>
            <? foreach ($this->params['breadcrumbs'] as $link => $caption) { ?>
                <? if ($link == '#') { ?>
                    <li class="breadcrumb-item active" aria-current="page"><?=$caption;?></li>
                <? } else { ?>
                    <li class="breadcrumb-item"><a href="<?=$link;?>"><?=$caption;?></a></li>
                <? } ?>
            <? } ?>
        <? } ?>
    </ol>
</nav>