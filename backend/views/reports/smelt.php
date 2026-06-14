<?php
/** @var yii\web\View $this */

use backend\models\db\PlannedTask;
use yii\helpers\Json;

$this->title = 'Отчеты. Отчет по плавкам';


?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">

        <?= $this->render('_form', [
            'model' => $searchModel,
        ]) ?>

        <hr>
        <div class="row">
            <div class="table-responsive table-float-header">
                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => null,
                    'columns' => [
                        [
                            'attribute' => 'date',
                            'label' => 'Дата'
                        ],
                        [
                            'attribute' => 'dateStart',
                            'content' => function ($model) {
                                if ($model->dateStart) {
                                    return substr($model->dateStart, 0 ,19);
                                } else {
                                    return '-';
                                }

                            },
                            'label' => 'Время начала'
                        ],
                        [
                            'attribute' => 'dateEnd',
                            'content' => function ($model) {
                                if ($model->dateEnd) {
                                    return substr($model->dateEnd, 0 ,19);
                                } else {
                                    return '-';
                                }
                            },
                            'label' => 'Время завершения'
                        ],
                        [
                            'attribute' => 'time_smelt',
                            'content' => function ($model) {

                                if (!$model->dateEnd or !$model->dateStart) {
                                    return '-';
                                }
                                $dateStart = new \DateTime(substr($model->dateStart, 0 ,19));
                                $dateEnd = new \DateTime(substr($model->dateEnd, 0 ,19));
                                $interval = $dateEnd->diff($dateStart);
                                return $interval->format('%h ч. %i м.');

                            },
                            'label' => 'Время плавки'
                        ],
                        [
                            'attribute' => 'task_number',
                            'contentOptions' => ['style' => 'vertical-align: middle;'],
                            'label' => 'Номер плавки'
                        ],
                        [
                            'attribute' => 'stoves.name',
                            'contentOptions' => ['style' => 'vertical-align: middle;'],
                            'label' => 'Печь'
                        ],
                        [
                            'attribute' => 'status',
                            'label' => 'Статус',
                            'content' => function ($model) {
                                return '<span class="badge bg-' . PlannedTask::getLabels($model->status) . '">' . PlannedTask::getStatuses($model->status) . '</span> '.
                                 '<span class="badge bg-' . PlannedTask::getLabels($model->status_molding) . '">' . PlannedTask::getStatuses($model->status_molding) . '</span>';
                            }
                        ],

                        [
                            'attribute' => 'master.username',
                            'label' => 'Мастер',
                            'content' => function ($model) {

                                return $model->master ? ($model->master->username) : '-';
                            }
                        ],
                        [
                            'attribute' => 'molder.name',
                            'label' => 'Формовщик',
                            'content' => function ($model) {
                                return $model->molder ? ($model->molder->username) : '-';
                            }
                        ],
                        [
                            'attribute' => 'lab.name',
                            'label' => 'Лаборант',
                            'content' => function ($model) {
                                return $model->lab ? ($model->lab->username) : '-';
                            }
                        ],
                        [
                            'attribute' => 'smelter.name',
                            'label' => 'Плавильщик',
                            'content' => function ($model) {
                                return $model->smelter ? ($model->smelter->username) : '-';
                            }
                        ],
                        [
                            'attribute' => 'filler.name',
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
                            'attribute' => 'material.name',
                            'label' => 'Материал',
                            'content' => function ($model) {
                                return $model->material ? ($model->material->name) : '-';
                            }
                        ],
                        [
                            'attribute' => 'taskDetails.number_bush',
                            'label' => 'Детали / Опоки / Кусты',
                            'format' => 'raw',
                            'content' => function ($model) {
                                $rows = [];
                                $rows[] = "<table class='table table-bordered table-sm mb-0'><thead><tr>
                                    <th>Деталь</th><th>Опока</th><th>Куст</th>
                                </tr></thead><tbody>";

                                foreach ($model->taskDetails as $taskDetail) {
                                    $detailName = $taskDetail->detail->name ?? '(не задано)';
                                    $flaskId = $taskDetail->flask_id ?? '-';
                                    $numberBush = $taskDetail->number_bush ?? '-';
                                    $rows[] = "<tr>
                                    <td>{$detailName}</td>
                                    <td>{$flaskId}</td>
                                    <td>{$numberBush}</td>
                                </tr>";
                                }

                                $rows[] = "</tbody></table>";
                                return implode("\n", $rows);
                            }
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
                            'attribute' => 'temperature',
                            'filter' => false,
                            'contentOptions' => ['style' => 'vertical-align: middle;'],
                            'label' => 'Температура'
                        ],
                        [
                            'attribute' => 'loading_fact',
                            'filter' => false,
                            'contentOptions' => ['style' => 'vertical-align: middle;'],
                            'label' => 'Факт загрузки, кг'
                        ],
                    ],
                    'layout' => "{items}\n{pager}",//\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                    'pager' => [
                        'class' => 'yii\bootstrap5\LinkPager',
                    ]
                ]);
                ?>
            </div>
        </div>
    </div>
</div>

<style>
    .table {
        font-size: 14px;
    }
</style>