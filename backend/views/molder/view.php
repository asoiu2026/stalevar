<?php

use backend\models\db\Events;
use backend\models\db\Flasks;
use yii\bootstrap5\ActiveForm;
use yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use backend\models\db\PlannedTask;

/** @var yii\web\View $this */

$this->title = 'Задание на плавку';
$id = $task->id;

?>

<div class="site-index">
    <h4>
        Задание на плавку <?= Html::a('Назад', '/molder', ['class' => 'btn btn-warning btn-lg btn-block']); ?>
    </h4>

    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show" role="alert">
            <?= $message ?>
        </div>
    <?php endforeach; ?>



    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="?tab=details"
               class="nav-link <?= Yii::$app->request->get('tab', 'details') == 'details' ? 'active' : '' ?>">
                Детали
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="?tab=flasks"
               class="nav-link <?= Yii::$app->request->get('tab', 'details') == 'flasks' ? 'active' : '' ?>">
                Опоки
            </a>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <div class="pt-2 tab-pane fade <?= Yii::$app->request->get('tab', 'details') == 'details' ? 'show active' : '' ?>"
             id="home" role="tabpanel" aria-labelledby="home-tab">

            <?= $this->render('views/details', [
                'task' => $task,
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]); ?>
        </div>

        <div class="pt-2 tab-pane fade <?= Yii::$app->request->get('tab', 'details') == 'flasks' ? 'show active' : '' ?>"
             id="profile" role="tabpanel" aria-labelledby="profile-tab">
            <?= $this->render('views/flasks', [
                'task' => $task,
                'flasksSearchModel' => $flasksSearchModel,
                'dataProviderFlasks' => $dataProviderFlasks,
            ]); ?>
        </div>

        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">...</div>
    </div>

    <?php if (in_array($task->status_molding, [PlannedTask::FORMING_PROGRESS])): ?>
        <?= Html::button('Окончание формовки', [
            'class' => 'btn btn-success btn-lg btn-block swal-confirm',
            'data-url' => '/molder/change-status?id=' . $task->id . '&status=' . PlannedTask::FORMING_END,
            'data-message' => 'Окончание формовки',
        ]); ?>

        <?= Html::button('Неисправность АФЛ', [
            'class' => 'btn btn-danger btn-lg btn-block swal-confirm',
            'data-url' => '/molder/change-status?id=' . $task->id . '&status=' . PlannedTask::FAIL_AFL,
            'data-message' => 'Неисправность АФЛ',
        ]); ?>
    <?php endif; ?>

    <?= \yii2mod\comments\widgets\Comment::widget([
        'model' => $task,
    ]); ?>
</div>

<?= Yii::$app->view->renderFile('@app/views/widgets/scroll_buttons.php'); ?>

<?php
$ids = [];
foreach ($dataProvider->getModels() as $model) {
    $ids[] = $model->id;
}
?>

<script>
    document.currentDetailsData = {
        'item_id': <?= $task['id'] ?>,
        'details_ids': <?= json_encode($ids) ?>
    };
</script>

<style>
    /* Уменьшаем высоту строк и размер текста */
    .grid-view table tr, .grid-view table td, .grid-view table th {
        padding-top: 4px;
        padding-bottom: 4px;
        font-size: 14px;
    }

    /* Корректируем кнопки */
    .grid-view .btn-sm {
        padding: 2px 6px;
        font-size: 11px;
    }

    /* Уменьшаем отступы у badge */
    .grid-view .badge {
        font-size: 11px;
        padding: 2px 6px;
    }

    /* Уменьшение размера списка в колонке 'Кусты' */
    .grid-view ul {
        margin: 0;
        padding-left: 15px;
    }
    .grid-view li {
        font-size: 11px;
        margin-bottom: 2px;
    }


</style>
