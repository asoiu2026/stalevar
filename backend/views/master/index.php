<?php

use \yii\grid\ActionColumn;
use \backend\models\db\PlannedTaskDetail;
use backend\models\db\PlannedTask;
use yii\helpers\Url;

/** @var yii\web\View $this */

$this->title = 'Плановые задания';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>

    <input type="hidden" name="startDate" value="<?= $startDate ?>">
    <input type="hidden" name="endDate" value="<?= $endDate ?>">

    <div class="body-content">
        <div class="row">
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
                     role="alert">
                    <?= $message ?>
                </div>
            <?php endforeach; ?>

            <div class="table-responsive">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <?php $i = 1;
                    foreach ($complexes as $complex) {

                        $current_complex_id = Yii::$app->request->get('complex_id', 1);

                        $active = ($i == $current_complex_id) ? 'active' : '';
                        $i++; ?>

                        <li class="nav-item" role="presentation">

                            <a href="/master/index?startDate=<?= $startDate; ?>&complex_id=<?= $complex['id']; ?>"
                               class="complex-nav-link nav-link <?= $active; ?>" data-val="<?= $complex['id']; ?>">
                                <?= $complex['name']; ?>
                            </a>

                        </li>
                    <?php } ?>
                </ul>
                <?= $this->render('_search', ['startDate' => $startDate, 'endDate' => $endDate]); ?>
                <div class="tab-content" id="pills-tabContent">

                    <?php
                        $currentUrl = Url::current([], true);
                        $filter_mode = Yii::$app->request->get('filter_mode', null);
                        $newUrl = Url::current(['filter_mode' => $filter_mode?null:'only_not_completed'], true);
                    ?>
                    <p class="mb-2"><a href="<?=$newUrl;?>">
                        <?php if ($filter_mode != 'only_not_completed') { echo 'Показать все задачи'; } else { echo 'Показать только задачи, требующие выполнения'; } ?>
                    </a></p>


                    <?php $i = 1;
                    foreach ($complexes as $complex) {

                        $current_complex_id = Yii::$app->request->get('complex_id', 1);

                        $active = ($i == $current_complex_id) ? 'show active' : '';

                        if (($complex['id'] != $current_complex_id)) continue;

                        $i++; ?>

                        <div class="" id="complex<?= $complex['id']; ?>">
                            <? echo \yii\grid\GridView::widget([
                                'dataProvider' => $complex['dataProvider'],
                                'filterModel' => null, //$complex['searchModel'],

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

                                    return [];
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
                                        'content' => function ($model) use ($complex) {
                                            return $model->material->name ? ($model->material->name) : '-';
                                        },
                                        'contentOptions' => function ($model) {
                                            return [
                                                'style' => 'vertical-align: middle;',
                                                'id' => 'material_' . $model->id,
                                            ];
                                        },
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Статус',
                                        'content' => function ($model) {

                                            if ($model->status != PlannedTask::CREATED) {
                                                return '<span class="badge bg-' . PlannedTask::getLabels($model->status) . '">Статус плавки: ' . PlannedTask::getStatuses($model->status) . '</span>' .
                                                    '<span class="badge bg-' . PlannedTask::getLabels($model->status_molding) . '">Статус формовки: ' . PlannedTask::getStatuses($model->status_molding) . '</span>';

                                            }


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
                                        'attribute' => 'fillers',
                                        'label' => 'Заливщики',
                                        'content' => function ($model) {
                                            $users = \backend\models\db\PlannedTasksUsers::find()
                                                ->where([
                                                    'task_id' => $model->id,
                                                    'role' => 'filler',
                                                ])
                                                ->all();

                                            $usersArray = [];
                                            foreach ($users as $u) {
                                                $usersArray[] = "<li>" . htmlspecialchars($u->user->username, ENT_QUOTES | ENT_HTML5) . "</li>";
                                            }

                                            return !empty($usersArray)
                                                ? "<ul>" . implode('', $usersArray) . "</ul>"
                                                : "<span class='text-muted text-center d-block'>Нет данных</span>";
                                        },

                                    ],
                                    [
                                        'attribute' => 'details',
                                        'label' => 'Кусты',
                                        'contentOptions' => function ($model) {
                                            return [
                                                //'style' => 'vertical-align: middle;',
                                                'id' => 'details_' . $model->id,
                                            ];
                                        },
                                        'content' => function ($model) use ($complex) {
                                            $details = PlannedTaskDetail::find()
                                                ->with('detail')
                                                ->where(['task_id' => $model->id])
                                                ->all();

                                            $counts = [];

                                            foreach ($details as $detail) {
                                                // Проверяем, что detail не null и имеет свойство name
                                                if ($detail->detail && isset($detail->detail->name)) {
                                                    $name = htmlspecialchars($detail->detail->name, ENT_QUOTES | ENT_HTML5);
                                                    if (!isset($counts[$name])) {
                                                        $counts[$name] = 1;
                                                    } else {
                                                        $counts[$name]++;
                                                    }
                                                }
                                            }

                                            $detailsArray = [];
                                            foreach ($counts as $name => $count) {
                                                $suffix = $count > 1 ? " ({$count} шт)" : '';
                                                $detailsArray[] = "<li>{$name}{$suffix}</li>";
                                            }

                                            return !empty($detailsArray)
                                                ? "<ul>" . implode('', $detailsArray) . "</ul>"
                                                : "<span class='text-muted text-center d-block'>Нет данных</span>";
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
                                        'content' => function ($model) use ($complex) {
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
                                    /*
                                    [
                                        'class' => ActionColumn::class,
                                        'template' => '{update} {delete}',
                                        'contentOptions' => ['style' => 'vertical-align: middle; width:90px; text-align: center; white-space: normal;'],
                                        'visibleButtons' => [
                                            'delete' => function ($model, $key, $index) {
                                                return $model->status != \backend\models\db\PlannedTask::SENT_TO_WORK;
                                            },
                                        ],
                                    ],
                                    */
                                    [
                                        'class' => 'yii\grid\ActionColumn',
                                        'template' => '<div style="position: absolute; top: 50%; margin-top: -42px; left: 40px;">{top}<br/>{up}<br/>{down}<br/>{bottom}</div>',
                                        'buttons' => [
                                            'top' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-angle-double-up"></i>', 'javascript:void(0);', [
                                                    'title' => 'В начало',
                                                    'onclick' => "update_priority(this, {$model->id}, 'top')"
                                                ]);
                                            },
                                            'up' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-chevron-up"></i>', 'javascript:void(0);', [
                                                    'title' => 'Выше',
                                                    'onclick' => "update_priority(this, {$model->id}, 'up')"
                                                ]);
                                            },
                                            'down' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-chevron-down"></i>', 'javascript:void(0);', [
                                                    'title' => 'Ниже',
                                                    'onclick' => "update_priority(this, {$model->id}, 'down')"
                                                ]);
                                            },

                                            'bottom' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-angle-double-down"></i>', 'javascript:void(0);', [
                                                    'title' => 'В конец',
                                                    'onclick' => "update_priority(this, {$model->id}, 'bottom')"
                                                ]);
                                            },
                                        ],
                                        'contentOptions' => function ($model) {
                                            return [
                                                'style' => 'width: 100px; text-align: center;',
                                            ];
                                        }
                                    ],
                                    /*
                                    [
                                        'label' => 'Действие',
                                        'format' => 'raw',
                                        'contentOptions' => ['style' => 'vertical-align: middle; text-align: center;'],
                                        'value' => function ($model) {
                                            $name = $model->status == PlannedTask::SENT_TO_WORK ? 'Отправлено' : 'Отправить';
                                            $cssClass = $model->status == PlannedTask::SENT_TO_WORK ? 'secondary' : 'primary';
                                            $url = \yii\helpers\Url::to(['/master/change-status', 'id' => $model->id, 'status' => PlannedTask::SENT_TO_WORK]);

                                            return \yii\helpers\Html::button($name, [
                                                'class' => 'btn btn-' . $cssClass . ' btn-sm swal-confirm',
                                                'data-url' => $url,
                                                //'data-confirm' => '',
                                                'disabled' => ($model->status == PlannedTask::SENT_TO_WORK),
                                                'data-message' => 'Подтвердите отправку плавки',
                                                //'data-title' => '',
                                                //'data-icon' => 'warning',
                                            ]);
                                        },
                                    ],
                                    */
                                    [
                                        'label' => 'Удаление',
                                        'format' => 'raw',
                                        'contentOptions' => ['style' => 'vertical-align: middle; text-align: center;'],
                                        'value' => function ($model) {
                                            $details = \yii\helpers\Html::a(
                                                'Кусты',
                                                \yii\helpers\Url::to(['/master/view', 'task_id' => $model->id]),
                                                [
                                                    'class' => 'btn btn-dark btn-sm w-100 mb-2',
                                                ]
                                            );

                                            $deleteButton = '';
                                            //if ($model->status == PlannedTask::CREATED or Yii::$app->user->can('admin')) {
                                                $deleteButton = \yii\helpers\Html::button(
                                                    'Удалить',
                                                    [
                                                        'class' => 'btn btn-danger btn-sm swal-confirm w-100 mb-2',
                                                        'data-url' => \yii\helpers\Url::to(['/master/delete', 'id' => $model->id]),
                                                        'data-message' => 'Вы уверены, что хотите удалить этот элемент?',
                                                    ]
                                                );
                                            //}

                                            $editButton = \yii\helpers\Html::a(
                                                'Редактировать',
                                                \yii\helpers\Url::to(['/master/update', 'id' => $model->id]),
                                                [
                                                    'class' => 'btn btn-warning btn-sm w-100 mb-2',
                                                ]
                                            );

                                            $name = $model->status == PlannedTask::SENT_TO_WORK ? 'Отправлено' : 'Отправить';
                                            $cssClass = $model->status == PlannedTask::SENT_TO_WORK ? 'secondary' : 'primary';
                                            $url = \yii\helpers\Url::to(['/master/change-status', 'id' => $model->id, 'status' => PlannedTask::SENT_TO_WORK]);

                                            $sendButton = \yii\helpers\Html::button($name, [
                                                'class' => 'btn btn-' . $cssClass . ' btn-sm swal-confirm w-100 mb-2',
                                                'data-url' => $url,
                                                //'data-confirm' => '',
                                                'disabled' => ($model->status != PlannedTask::CREATED),
                                                'data-message' => 'Подтвердите отправку плавки',
                                                //'data-title' => '',
                                                //'data-icon' => 'warning',
                                            ]);

                                            return $editButton . $details . $sendButton . $deleteButton;
                                        },
                                    ]

                                ],
                                'layout' => "{items}\n{pager}",//\n{summary}",
                                'pager' => [
                                    'class' => 'yii\bootstrap5\LinkPager',
                                ],
                                'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                            ]);

                            ?>


                            <?php
                            $results = [];
                            foreach ($complex['dataProvider']->models as $model) {
                                $results[$model['id']] = ['item_id' => $model['id'], 'status' => $model['status'], 'status_molding' => $model['status_molding'], 'min_weight' => $model['min_weight']];
                            }
                            ?>

                            <script>

                                document.interval_currentStatusList = setInterval(interval_currentStatusList, 3000);

                                function interval_currentStatusList() {

                                    $.ajax({
                                        method: "POST",
                                        dataType: 'json',
                                        url: "/master/index-check",
                                        data: {
                                            task_list: <?=json_encode($results);?>,
                                            //date: '<?//=$startDate;?>',
                                            startDate: '<?=$startDate;?>',
                                            endDate: '<?=$endDate;?>',
                                            complex_id: <?=$current_complex_id;?>
                                        }
                                    }).done(function (data) {
                                        if (data.updated) {
                                            clearInterval(document.interval_currentStatusList);
                                            Swal.fire({title: data.caption, confirmButtonText: "Ок"}).then((result) => {
                                                window.location.reload();
                                            });
                                        }
                                    });

                                }

                            </script>


                            <div class="row">
                                <div class="col-md-12">
                                    <?= \yii\helpers\Html::a('<i class="fa fa-plus"></i> Добавить задание (' . $complex['name'] . ')', '/master/create?complex_id=' . $complex['id'], ['class' => 'btn btn-success btn-lg btn-block w-100 mb-2 ']); ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table {
        font-size: 14px;
    }
</style>

<script>

    function update_priority(_obj, id, direction) {
        var tr = $(_obj).closest('tr');
        var table = tr.closest('table');
        var startDate = $('input[name="startDate"]').val();
        var endDate = $('input[name="endDate"]').val();

        if (direction === 'top') {
            var firstRow = table.find('tbody tr').first();
            $(tr).insertBefore(firstRow);
        } else if (direction === 'bottom') {
            var lastRow = table.find('tbody tr').last();
            $(tr).insertAfter(lastRow);
        } else if (direction === 'up') {
            var tr2exchange = $(tr).prev();
            $(tr).insertBefore(tr2exchange);
        } else if (direction === 'down') {
            var tr2exchange = $(tr).next();
            $(tr).insertAfter(tr2exchange);
        }

        $.ajax({
            method: "POST",
            url: "/master/priority-exchange", // путь контроллера
            data: {
                current_id: tr.attr('data-key'),
                direction: direction,
                startDate: startDate,
                endDate: endDate
            }
        });
    }

    function changeTask(_obj, parameter) {

        var tr = $(_obj).closest('tr');
        var current_id = tr.attr('data-key');

        console.log(_obj.value);
        console.log(parameter);

        $.ajax({
            method: "POST",
            url: "/master/update-task-parameter",
            data: {
                id: current_id,
                parameter: parameter,
                value: _obj.value
            }
        }).done(function (data) {

            $('#min_weight_' + current_id).html(data.min_weight);
            $('.select-bushes-' + current_id).val(data.count_bush);

        });


    }


</script>