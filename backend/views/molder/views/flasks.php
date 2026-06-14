<?php

use backend\models\db\Flasks;
use backend\models\db\PlannedTask;
use yii\bootstrap5\Html;
use \yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Опоки';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">

            <?php
            if (!Yii::$app->authManager->checkAccess(Yii::$app->user->identity->id, 'molder')) {
                echo \yii\helpers\Html::a('Добавить опоку', '/flasks/create', ['class' => 'btn btn-success btn-lg btn-block w-100 mb-2 ']);
            }
            ?>

            <div class="table-responsive-- table-float-header">
                <?php

                $template = '{update} {delete}';
                if (Yii::$app->authManager->checkAccess(Yii::$app->user->identity->id, 'molder')) {
                    $template = '{update}';
                }
                ?>

                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProviderFlasks,
                    'filterModel' => null,
                    'rowOptions' => function ($model, $key, $index, $grid) {
                        return [
                            'class' => 'clickable-row',
                            'data-url' => Url::to(['/molder/update-flask', 'id' => $model->id, 'task_id' => Yii::$app->request->get('id')]),
                            'style' => 'cursor: pointer;',
                        ];
                    },
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                            'filter' => false
                        ],
                        [
                            'attribute' => 'name',
                            'label' => 'Название',
                            'filter' => false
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
                            'class' => ActionColumn::class,
                            'template' => '{update}', // Добавили кастомную кнопку
                            'buttons' => [
                                'update' => function ($url, $model, $key) {
                                    $url = \yii\helpers\Url::to(['/molder/update-flask', 'id' => $model->id, 'task_id' => Yii::$app->request->get('id')]);

                                    return \yii\helpers\Html::a('<i class="fas fa-edit"></i>', $url, [
                                        'class' => 'btn btn-primary btn-sm',
                                        'title' => 'Редактировать',
                                    ]);
                                },
                            ],
                            'visibleButtons' => [
                                'update' => function ($model, $key, $index) {
                                    $task_id = Yii::$app->request->get('id');
                                    $task = PlannedTask::find()->where(['id' => $task_id])->one();
                                    return !in_array($task->status_molding, [PlannedTask::FORMING_END, PlannedTask::FAIL_AFL]);
                                }
                            ]
                        ],
                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]); ?>
            </div>

        </div>
    </div>
</div>

