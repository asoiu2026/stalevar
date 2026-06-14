<?php

use backend\models\db\PlannedTask;
use backend\models\db\PlannedTaskDetail;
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
        // 1) режим по умолчанию — фильтр включён
        $filter_mode = Yii::$app->request->get('filter_mode', 'only_not_completed');
        $isFiltered  = ($filter_mode === 'only_not_completed');
        $newUrl      = Url::current(['filter_mode' => $isFiltered ? 'all' : 'only_not_completed'], true);
        ?>
        <p class="mb-2">
            <a href="<?=$newUrl;?>">
                <?= $isFiltered ? 'Показать все задачи' : 'Показать только задачи, требующие выполнения'; ?>
            </a>
        </p>



        <div class="row">

            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
                     role="alert">
                    <?= $message ?>
                </div>
            <?php endforeach; ?>

            <div class="table-responsive">
                <?= $this->render('_search', ['date' => $date]); ?>

                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <?php $i = 1;
                    foreach ($complexes as $complex) {

                        $current_complex_id = Yii::$app->request->get('complex_id', 1);

                        $active = ($i == $current_complex_id) ? 'active' : '';
                        $i++; ?>
                        <li class="nav-item" role="presentation">

                            <a href="/tasks/index?date=<?=$date;?>&complex_id=<?= $complex['id']; ?>"
                               class="complex-nav-link nav-link <?= $active; ?>" data-val="<?= $complex['id']; ?>">
                                <?= $complex['name']; ?>
                            </a>

                        </li>
                    <?php } ?>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <?php $i = 1;
                    foreach ($complexes as $complex) {
                        $current_complex_id = Yii::$app->request->get('complex_id', 1);
                        if (($complex['id'] != $current_complex_id)) continue;
                        $i++; ?>
                        <div class="" id="complex<?= $complex['id']; ?>" >

                            <? //php foreach ($complex['dataProvider']->models as $model) { ?>

                            <?php
                            $complex['dataProvider']->pagination = false;

                            $focusId = null;
                            foreach ($complex['dataProvider']->models as $m) {
                                if (in_array($m->status, [
                                    PlannedTask::IN_PROGRESS,
                                    PlannedTask::LAB_RESEARCH,
                                    PlannedTask::LAB_COMPLETED_BAD,
                                    PlannedTask::LAB_COMPLETED_GOOD,
                                    PlannedTask::LAB_ALLOW_WITH_DEVIATION,
                                    PlannedTask::LAB_ALLOW,
                                    //PlannedTask::FINISHED_WITH_DEVIATION,
                                    //PlannedTask::FAIL_AFL,
                                    //PlannedTask::DRAINING_IN_MOLDS,
                                    //PlannedTask::STOVE_ERROR,
                                ])) { $focusId = $m->id; break; }
                            }
                            if ($focusId === null) {
                                foreach ($complex['dataProvider']->models as $m) {
                                    if ($m->status === \backend\models\db\PlannedTask::SENT_TO_WORK) { $focusId = $m->id; break; }
                                }
                            }
                            ?>

                            <? echo \yii\grid\GridView::widget([
                                'dataProvider' => $complex['dataProvider'],
                                'filterModel' => null,

                                'rowOptions'   => function ($model) use ($isFiltered, $focusId) {
                                    if (!Yii::$app->user->can('admin')) {
                                        if ($isFiltered) {
                                            if ($focusId === null || $model->id !== $focusId) {
                                                return ['style' => 'display: none'];
                                            }
                                        }
                                    }
                                    return [
                                        'class'    => 'clickable-row',
                                        'data-url' => \yii\helpers\Url::to(['tasks/view/'.$model->id]),
                                        'style'    => 'cursor: pointer;',
                                    ];
                                },

                                /*
                                'rowOptions' => function ($model, $key, $index, $grid) use ($filter_mode) {

                                    if ($filter_mode != 'only_not_completed') {

                                        if($index > 1){
                                            return ['style' => 'display: none']; // скрыть строку визуально
                                        }

                                        /**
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
                                        //////
                                    }

                                    return [
                                        'class' => 'clickable-row',
                                        'data-url' => Url::to(['tasks/view/'.$model->id]),
                                        'style' => 'cursor: pointer;',
                                    ];
                                },
                                */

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
                                        'attribute' => 'material.name',
                                        'label' => 'Материал',
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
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
                                        'enableSorting' => false,
                                        'attribute' => 'status',
                                        'label' => 'Статус плавки',
                                        'content' => function ($model) {

                                            $duplicate = '';
                                            if($model->is_duplicate){
                                                $duplicate = '<span class="badge bg-info">Дубль задачи</span>';
                                            }


                                            return '<span class="badge bg-' . PlannedTask::getLabels($model->status) . '">' . PlannedTask::getStatuses($model->status) .'</span> ' . $duplicate;



                                        },
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
                                    ],
                                    [
                                        'attribute' => 'status_molding',
                                        'label' => 'Статус формовки',
                                        'content' => function ($model) {
                                            return '<span class="badge bg-' . PlannedTask::getLabels($model->status_molding) . '">' . PlannedTask::getStatuses($model->status_molding);
                                        },
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
                                    ],
                                    [
                                        'attribute' => 'complexes.name',
                                        'label' => 'Комплекс',
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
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
                                        'content' => function ($model) use ($complex) {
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
                                        'filter' => false,
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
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
                            ]); ?>


                            <?php
                                $results = [];
                                foreach ($complex['dataProvider']->models as $model) {
                                    $results[$model['id']] = ['item_id' => $model['id'], 'status' => $model['status'], 'status_molding' => $model['status_molding']];
                                }
                            ?>

                            <script>

                                document.interval_currentStatusList = setInterval(interval_currentStatusList, 3000);

                                function interval_currentStatusList() {

                                    $.ajax({
                                        method: "POST",
                                        dataType: 'json',
                                        url: "/tasks/index-check",
                                        data: {
                                            task_list: <?=json_encode($results);?>,
                                            date: '<?=$date;?>',
                                            complex_id: <?=$current_complex_id;?>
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
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>