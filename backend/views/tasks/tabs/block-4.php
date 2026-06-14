<?php

?>

<div class="tab-pane fade <? if (Yii::$app->request->get('tab_name') == 'block-4') { ?>show active<? } ?>"
     id="block-4" role="tabpanel" aria-labelledby="pills-contact-tab">

    <?= $comments = \yii2mod\comments\widgets\Comment::widget([
        'model' => $model,
    ]);
    ?>

</div>