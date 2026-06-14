<?php
$this->title = 'Редактирование куста'

/** @var yii\web\View $this */
/** @var backend\models\db\PlannedTaskDetail $model */

?>
<div class="site-index">
    <div class="body-content">
        <div class="row">
            <?= $this->render('_form', [
                'model' => $model,
                'backLink' => $backLink
            ]) ?>
        </div>
    </div>
</div>

