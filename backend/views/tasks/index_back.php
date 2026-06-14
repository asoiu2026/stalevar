<?php

use backend\models\db\PlannedTaskDetail;
use \yii\grid\ActionColumn;
use \backend\models\db\PlannedTask;

/** @var yii\web\View $this */

$this->title = 'Мои задания';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">
            <div class="table-responsive">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <?php $i = 1;
                    foreach ($complexes as $complex) {

                        $current_complex_id = Yii::$app->request->get('complex_id', 1);

                        $active = ($i == $current_complex_id) ? 'active' : '';
                        $i++; ?>
                        <li class="nav-item" role="presentation">
                            <button class="complex-nav-link nav-link <?= $active; ?>"
                                    id="complex<?= $complex['id']; ?>-tab"
                                    onclick="updateURLParameter(window.location.href, 'complex_id', <?= $complex['id']; ?>);"
                                    data-val="<?= $complex['id']; ?>"
                                    data-bs-toggle="pill" data-bs-target="#complex<?= $complex['id']; ?>" type="button"
                                    role="tab" aria-controls="complex<?= $complex['id']; ?>"
                                    aria-selected="true"><?= $complex['name']; ?></button>
                        </li>
                    <?php } ?>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    <?php $i = 1;
                    foreach ($complexes as $complex) {
                        $current_complex_id = Yii::$app->request->get('complex_id', 1);
                        $active = ($i == $current_complex_id) ? 'show active' : '';
                        $i++; ?>
                        <div class="tab-pane fade <?= $active; ?>" id="complex<?= $complex['id']; ?>" role="tabpanel"
                             aria-labelledby="complex<?= $complex['id']; ?>-tab">

                            <?php if (empty($complex['dataProvider']->models)) { ?>
                                <p>Заданий по плану нет!</p>
                            <?php } ?>

                            <?php foreach ($complex['dataProvider']->models as $model) { ?>

                                <div class="card">
                                    <div class="card-body">

                                        <h2><span id="status-block-<?= $model['id']; ?>"
                                                  class="badge bg-<?= PlannedTask::getLabels($model['status']) ?>"><?= PlannedTask::getStatuses($model['status']) ?></span>
                                        </h2>

                                        <h5 class="card-subtitle mb-2 text-muted">
                                            Материал: <?= $model['material']['name']; ?></h5>
                                        <h6 class="card-title">Детали: <br> <?
                                            $details = PlannedTaskDetail::find()
                                                ->with('detail')
                                                ->where([
                                                    'task_id' => $model->id,
                                                ])
                                                ->all();

                                            $detailsArray = [];
                                            foreach ($details as $detail) {
                                                $detailsArray[] = $detail->detail->name;
                                            }

                                            echo implode('<br>', $detailsArray);

                                            ?></h6>

                                        <p class="card-text">
                                            <span class="badge bg-info">Дата: <?= $model['date']; ?></span>

                                        <ul class="list-group mb-2">
                                            <li class="list-group-item">Количество деталей в
                                                кусте: <?= $model['count_details_bush']; ?></li>
                                            <li class="list-group-item">Количество
                                                кустов: <?= $model['count_bush']; ?></li>
                                            <li class="list-group-item">Мин вес плавки,
                                                кг: <?= $model['min_weight']; ?></li>
                                        </ul>

                                        <a href="/tasks/view/<?= $model['id']; ?>" type="button"
                                           class="btn btn-success w-100">Перейти в задачу</a>

                                    </div>
                                </div>

                                <script>
                                    document.updatePageStatusChanged = true;
                                    document.taskStatusCheck = [
                                        [<?=$model['id'];?>, <?=$model['status'];?>]
                                    ];
                                </script>

                            <? } ?>

                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>