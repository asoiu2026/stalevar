<?php

use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
use backend\models\db\Samples;
use \yii\grid\ActionColumn;
use yii\helpers\Url;
use Yii;

/** @var yii\web\View $this */

$this->title = 'Плановые задания';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>

    <div class="body-content">

        <?php
        $currentUrl = Url::current([], true);
        $filter_mode = Yii::$app->request->get('filter_mode', null);
        $newUrl = Url::current(['filter_mode' => $filter_mode?null:'only_not_completed'], true);
        ?>
        <p class="mb-2"><a href="<?=$newUrl;?>">
                <?php if ($filter_mode != 'only_not_completed') { echo 'Показать все задачи'; } else { echo 'Показать только задачи, требующие выполнения'; } ?>
            </a></p>

        <div class="row">
            <div class="table-responsive">
                <?= $this->render('_search', ['date' => $date]); ?>
                <div class="tab-content" id="pills-tabContent">
                    <? echo \yii\grid\GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => null,

                        'rowOptions' => function ($model, $key, $index, $grid) use ($filter_mode) {

                            if ($filter_mode != 'only_not_completed') {
                                if (in_array($model->status, [
                                        PlannedTask::FINISHED_WITH_DEVIATION,
                                        PlannedTask::FINISHED_SUCCESS,
                                        PlannedTask::FAIL_AFL,
                                        PlannedTask::DRAINING_IN_MOLDS,
                                        PlannedTask::STOVE_ERROR
                                    ]
                                )) {
                                    return ['style' => 'display: none']; // скрыть строку визуально
                                }
                            }

                            return [
                                'class' => 'clickable-row',
                                'data-url' => Url::to(['lab/view/'.$model->id]),
                                'style' => 'cursor: pointer;',
                            ];
                        },

                        'columns' => [
                            [
                                'attribute' => 'id',
                                'label' => 'ID',
                                'contentOptions' => ['style' => 'vertical-align: middle;'],
                            ],
                            [
                                'attribute' => 'dateTime',
                                'label' => 'Дата',
                                'contentOptions' => ['style' => 'vertical-align: middle;'],
                                'value' => function ($model) {
                                    return date('Y-m-d H:i:s', strtotime($model->dateTime));
                                },
                            ],
                            [
                                'attribute' => 'task_number',
                                'contentOptions' => ['style' => 'vertical-align: middle;'],
                                'value' => function ($model) {
                                    return PlannedTask::getNumber($model->id);
                                },
                                'label' => 'Номер задачи'
                            ],
                            [
                                'attribute' => 'material.name',
                                'label' => 'Материал',
                                'content' => function ($model) {
                                    return $model->material->name ?? null;
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'material_' . $model->id,
                                    ];
                                },
                            ],
                            [
                                'enableSorting' => false,
                                'attribute' => 'status',
                                'label' => 'Статус',
                                'content' => function ($model) {
                                    return '<span class="badge bg-' . PlannedTask::getLabels($model->status) . '">' . PlannedTask::getStatuses($model->status);
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'status_' . $model->id,
                                    ];
                                },
                            ],
                            [
                                'attribute' => 'master.name',
                                'label' => 'Мастер',
                                'content' => function ($model) {
                                    return $model->master ? ($model->master->username) : '-';
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'master_' . $model->id,
                                    ];
                                },
                            ],
                            [
                                'attribute' => 'molder.name',
                                'label' => 'Формовщик',
                                'content' => function ($model) {
                                    return $model->molder ? ($model->molder->username) : '-';
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'molder_' . $model->id,
                                    ];
                                },

                            ],
                            [
                                'attribute' => 'lab.name',
                                'label' => 'Лаборант',
                                'content' => function ($model) {
                                    return $model->lab ? ($model->lab->username) : '-';
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'lab_' . $model->id,
                                    ];
                                },

                            ],
                            [
                                'attribute' => 'smelter.name',
                                'label' => 'Плавильщик',
                                'content' => function ($model) {
                                    return $model->smelter ? ($model->smelter->username) : '-';
                                },
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'smelter_' . $model->id,
                                    ];
                                },

                            ],


                            [
                                'attribute' => 'details',
                                'label' => 'Кусты',
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'details_' . $model->id,
                                    ];
                                },
                                'content' => function ($model)  {
                                    $details = PlannedTaskDetail::find()
                                        ->with('detail')
                                        ->where(['task_id' => $model->id])
                                        ->all();

                                    $counts = [];

                                    foreach ($details as $detail) {
                                        $name = htmlspecialchars($detail->detail->name, ENT_QUOTES | ENT_HTML5);
                                        if (!isset($counts[$name])) {
                                            $counts[$name] = 1;
                                        } else {
                                            $counts[$name]++;
                                        }
                                    }

                                    $detailsArray = [];
                                    foreach ($counts as $name => $count) {
                                        $suffix = $count > 1 ? " ({$count} шт)" : '';
                                        $detailsArray[] = "<li>{$name}{$suffix}</li>";
                                    }

                                    return !empty($detailsArray)
                                        ? "<ul>" . implode('', $detailsArray) . "</ul>"
                                        : "<span class='text-muted'>Нет данных</span>";
                                },

                            ],


                            [
                                'attribute' => 'count_bush',
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'count_bush_' . $model->id,
                                    ];
                                },
                                'content' => function ($model) {
                                    return $model->count_bush;
                                },
                            ],


                            [
                                'attribute' => 'count_details_bush',
                                'filter' => false,
                                'contentOptions' => ['style' => 'vertical-align: middle;'],
                            ],
                            [
                                'attribute' => 'min_weight',
                                'contentOptions' => function ($model) {
                                    return [
                                        'style' => 'vertical-align: middle;',
                                        'id' => 'min_weight_' . $model->id,
                                    ];
                                }

                            ],

                            [
                                'class' => ActionColumn::class,
                                'template' => '{view}',
                                'icons' => [
                                    'eye-open' => '<i class="fa fa-gavel" aria-hidden="true"></i>'
                                ],
                                'contentOptions' => ['style' => 'vertical-align: middle; width:90px; text-align: center; white-space: normal;'],
                            ],
                        ],
                        'layout' => "{items}\n{pager}",//\n{summary}",
                        'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                    ]);

                    ?>


                    <?php
                    $results = [];
                    foreach ($dataProvider->models as $model) {
                        $results[$model['id']] = ['item_id' => $model['id'], 'status_id' => $model['status']];
                    }
                    ?>

                    <script>

                        document.interval_currentStatusList = setInterval(interval_currentStatusList, 3000);

                        function interval_currentStatusList() {

                            $.ajax({
                                method: "POST",
                                dataType: 'json',
                                url: "/lab/index-check",
                                data: {
                                    task_list: <?=json_encode($results);?>,
                                    date: '<?=$date;?>',
                                }
                            }).done(function (data) {
                                if (data.updated) {
                                    clearInterval(document.interval_currentStatusList);
                                    Swal.fire({title: data.caption, confirmButtonText: "Ок"}).then((result) => { window.location.reload(); });
                                }
                            });

                        }

                    </script>


                </div>
            </div>
        </div>
    </div>
</div>