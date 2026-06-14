<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">

        <ul>
            <? if (Yii::$app->user->can('admin')) { ?>
            <li>
                <a href="reports/logs">Действия в системе</a>
            </li>
            <? } ?>
            <li>
                <a href="reports/smelt">Отчет по плавкам</a>
            </li>
            <li>
                <a href="reports/samples">Отчет по пробам</a>
            </li>
        </ul>

    </div>
</div>