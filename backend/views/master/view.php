<?php

use backend\models\db\PlannedTask;
use backend\models\search\PlannedTasksDetailsSearchModel;
use \yii\grid\ActionColumn;
use \backend\models\db\Flasks;
use \backend\models\db\PlannedTaskDetail;

/** @var yii\web\View $this */
/* @var $searchModel PlannedTasksDetailsSearchModel */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->title = 'Кусты';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
                     role="alert">
                    <?= $message ?>
                </div>
            <?php endforeach; ?>

            <div class="col-9">
                <?= \yii\helpers\Html::a('Добавить куст', '/master/create-detail/?task_id=' . $task_id, ['class' => 'btn btn-success btn-lg btn-block w-100 mb-2 ']); ?>
            </div>
            <div class="col-3">
                <?= \yii\helpers\Html::a('Назад в план!', $backLink, ['class' => 'btn btn-warning btn-lg btn-block w-100 mb-2 ']); ?>
            </div>


            <div class="table-responsive-- table-float-header">
                <?= \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    //'filterModel' => $searchModel,
                    'showFooter' => true,
                    'filterModel' => null,
                    'columns' => [
                        /*
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                        ],
                        */
                        [
                            'attribute' => 'detail.name',
                            'label' => 'Название',
                        ],
                        [
                            'attribute' => 'detail.number_details',
                            'label' => 'Число деталей',
                            'footer' => Yii::$app->formatter->asDecimal($dataProvider->query->sum('details.number_details')),

                        ],
                        [
                            'attribute' => 'detail.weight',
                            'label' => 'Вес',
                            'footer' => Yii::$app->formatter->asDecimal((clone $dataProvider->query)->andWhere([PlannedTaskDetail::tableName() . '.status' => Flasks::STATUS_SUCCESS])->sum('details.weight'), 2),
                        ],
                        [
                            'attribute' => 'flask_id',
                            'label' => 'Опока',
                        ],
                        [
                            'attribute' => 'number_bush',
                            'label' => 'Номер куста',
                        ],



                        [
                            'attribute' => 'status',
                            'label' => 'Статус',
                            'content' => function ($model) {
                                return '<span class="badge bg-' . Flasks::getLabels($model->status) . '">' . Flasks::getStatuses($model->status);
                            },
                            'filter' => false
                        ],
                        [
                            'label' => 'Действия',
                            'format' => 'raw',
                            'contentOptions' => ['style' => 'vertical-align: middle; text-align: center;'],
                            'value' => function ($model) use ($task) {

                                $deleteButton = '';
                                $editButton = '';

                                if (!in_array($task->status,[
                                        PlannedTask::FINISHED_WITH_DEVIATION,
                                        PlannedTask::FINISHED_SUCCESS,
                                        PlannedTask::FAIL_AFL,
                                        PlannedTask::DRAINING_IN_MOLDS,
                                        PlannedTask::STOVE_ERROR
                                    ] )
                                    /* $task->status != PlannedTask::CREATED  */
                                    or Yii::$app->user->can('admin')) {
                                    $deleteButton = \yii\helpers\Html::button(
                                        'Удалить',
                                        [
                                            'class' => 'btn btn-danger btn-sm swal-confirm w-100 mb-2',
                                            'data-url' => \yii\helpers\Url::to(["/master/delete-detail?task_id={$task->id}&id={$model->id}"]),
                                            'data-message' => 'Вы уверены, что хотите удалить этот элемент?',
                                        ]
                                    );

                                    $editButton = \yii\helpers\Html::a(
                                        'Редактировать',
                                        \yii\helpers\Url::to(["/master/update-detail?task_id={$task->id}&id={$model->id}"]),
                                        [
                                            'class' => 'btn btn-warning btn-sm w-100 mb-2',
                                        ]
                                    );
                                }


                                return $editButton . $deleteButton;
                            },
                        ]

                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]); ?>
            </div>

        </div>
    </div>
</div>

