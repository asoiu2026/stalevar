<?php

use \backend\helpers\CommonHelper;
use backend\models\db\PlannedTaskDetail;
use yii\grid\ActionColumn;
use yii\helpers\Html;
use \backend\models\db\PlannedTask;
use \backend\widgets\ModifierWidget;

/** @var yii\web\View $this */

$this->title = 'Карта плавки';

?>

<div class="site-index">
    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
             role="alert">
            <?= $message ?>
        </div>
    <?php endforeach; ?>
    <h4>Карта плавки</h4>
    <ul class="nav nav-pills mb-3" id="interface-tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link <? if ((Yii::$app->request->get('tab_name') == 'block-1') or (!Yii::$app->request->get('tab_name'))) { ?>active<? } ?>"
                    href="/tasks/view/<?=$model->id;?>?tab_name=block-1">
                <i class="fa fa-cogs" aria-hidden="true"></i>
                Базовые параметры
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link <? if (Yii::$app->request->get('tab_name') == 'block-2') { ?>active<? } ?>"
               href="/tasks/view/<?=$model->id;?>?tab_name=block-2">
                <i class="fa fa-eyedropper" aria-hidden="true"></i>
                Химический состав плавки
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link <? if (Yii::$app->request->get('tab_name') == 'block-3') { ?>active<? } ?>"
               href="/tasks/view/<?=$model->id;?>?tab_name=block-3">
                <i class="fa fa-microphone" aria-hidden="true"></i>
                Аудиозапись
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link <? if (Yii::$app->request->get('tab_name') == 'block-4') { ?>active<? } ?>"
               href="/tasks/view/<?=$model->id;?>?tab_name=block-4">
                <i class="fa fa-comments" aria-hidden="true"></i>
                Комментарии
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <?= \yii\helpers\Html::a('Назад', '/tasks', ['class' => 'btn btn-warning ms-2']); ?>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">

        <?=$this->render('tabs/'.Yii::$app->request->get('tab_name', 'block-1'), [
            'model' => $model,
            'id' => $id,
            'stoves' => $stoves,
            'material' => $material,
            'audioFiles' => $audioFiles,
            'modifiers' => $modifiers,
            'sampleRecord' => $sampleRecord,
           ]);

        ?>

    </div>

</div>

<?= Yii::$app->view->renderFile('@app/views/widgets/scroll_buttons.php'); ?>

<script>
    document.currentStatusData = {
        'item_id': <?=$model['id'];?>,
        'status_id': <?=$model['status'];?>
    }; 

    document.currentSampleData = {
        'item_id': <?=$model['id'];?>,
        'sample_id': <?=$sampleRecord->id??0;?>
    };
</script>