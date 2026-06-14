<?php

use backend\models\db\PlannedTaskDetail;
use yii\helpers\Html;
use \backend\models\db\PlannedTask;

?>

<div class="tab-pane fade <? if ((Yii::$app->request->get('tab_name') == 'block-1') or (!Yii::$app->request->get('tab_name'))) { ?>show active<? } ?>"
     id="block-1" role="tabpanel" aria-labelledby="pills-home-tab">

    <div class="card mb-2">
        <div class="card-body">

            <div class="row">
                <div class="col-8">

                    <h5 class="card-subtitle mb-2 mt-2"><strong>№ плавки:</strong> <?= PlannedTask::getNumber($model['id']); ?></h5>
                    <h5 class="card-subtitle mb-2 mt-2"><strong>Материал:</strong> <?= $model['material']['name']; ?></h5>
                    <span class="badge bg-info mb-2">Дата: <?= $model['date']; ?></span>
                    <h6 class="card-title"><strong>Кусты:</strong> <br> <?
                        $details = PlannedTaskDetail::find()
                            ->with('detail')
                            ->where([
                                'task_id' => $model->id,
                            ])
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
                            $detailsArray[] = "{$name} {$suffix}";
                        }

                        echo implode(', ', $detailsArray);

                        ?>

                    </h6>
                </div>
                <div class="col-4">
                    <h2>
                        <span id="status-block-<?= $model['id']; ?>"
                              class="w-100 mb-2 badge bg-<?= PlannedTask::getLabels($model['status']); ?>"><?= PlannedTask::getStatuses($model['status']); ?></span>

                        <?php
                        if ($model['status_molding'] != PlannedTask::FORMING_END) { ?>
                            <span class="w-100 badge bg-danger fs-4">Формовка еще не окончена</span>
                        <?php } ?>
                    </h2>
                </div>
            </div>
            <div class="card-text">
                <div class="mb-2">
                    <?php if ($model->loading_fact != null && $model->stoves != null) { ?>
                    <?php
                    $taskReady = true;
                    ?>
                    <?= Html::a('<i class="fa fa-check"></i> Сдать пробу',
                        '/tasks/change-status?id='. $id.'&status=' . PlannedTask::LAB_RESEARCH,
                        [
                            'class' => 'btn btn-success btn-lg btn-block ' . (!$taskReady ? 'invisible' : ''),
                            'id' => 'to_lab'
                        ]);
                    ?>
                    <?php  } ?>

                    <?php if ($model->status == PlannedTask::FAIL_AFL or $model->status == PlannedTask::DRAINING_IN_MOLDS) { ?>
                        <?= Html::a('<i class="fa fa-check"></i> Слив по изложницам', '/tasks/draining-in-molds?id=' . $id, ['class' => 'btn btn-success btn-lg btn-block blinking-btn']); ?>
                    <?php } ?>

                    <?php if (($model->status == PlannedTask::LAB_ALLOW or $model->status == PlannedTask::LAB_ALLOW_WITH_DEVIATION or $model->status == PlannedTask::DRAINING_IN_MOLDS) and $model->status_molding == PlannedTask::FORMING_END and $model->status != PlannedTask::DRAINING_IN_MOLDS) { ?>
                        <?= Html::a('<i class="fa fa-check"></i> Задача завершена', '/tasks/change-status?id=' . $id . '&status=' . PlannedTask::FINISHED_SUCCESS, ['class' => 'btn btn-success btn-lg btn-block']); ?>
                    <?php } ?>
                    <?php if ($model->status == PlannedTask::LAB_ALLOW_WITH_DEVIATION and $model->status_molding == PlannedTask::FORMING_END) { ?>
                        <?= Html::a('<i class="fa fa-check"></i> Задача завершена (Выпуск с отклонением)', '/tasks/change-status?id=' . $id . '&status=' . PlannedTask::FINISHED_WITH_DEVIATION, ['class' => 'btn btn-danger btn-lg btn-block']); ?>
                    <?php } ?>
                </div>

                <table class="table table-bordered border border-secondary border-3">
                    <thead>
                    <tr>
                        <th scope="col" class="align-middle text-center table-info-column">Мин вес, кг</th>
                        <th scope="col" class="align-middle text-center table-info-column">Необходимо загрузить, кг</th>
                        <th scope="col" class="align-middle text-center table-info-column">Факт загрузки, кг</th>
                        <th scope="col" class="align-middle text-center table-info-column">Температура слива, С:</th>
                        <th scope="col" class="align-middle text-center ">Печь</th>
                        <? if ($model->stoves_id) { ?>
                            <th scope="col" class="text-danger text-center align-middle ">Неисправность</th>
                        <? } ?>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="align-middle text-center"><?= $model['min_weight']; ?></td>
                        <td class="align-middle text-center"><?= PlannedTask::getNeedWeight($model['min_weight'], $material->percentage_of_carbon_monoxide); ?></td>
                        <td class="align-middle text-center">
                            <div class="input-group">
                                <?= Html::input(
                                    'number',
                                    "loading_fact",
                                    $model['loading_fact'],
                                    [
                                        'id' => 'loading-fact-input-' . $model['id'], // уникальный id
                                        'class' => 'form-control border border-secondary border-3',
                                        'step' => 0.01,
                                        'min' => 1
                                        // Убираем 'onchange'!
                                    ]
                                ); ?>
                                <button
                                        class="btn btn-success"
                                        type="button"
                                        onclick="changeTask(document.getElementById('loading-fact-input-<?= $model['id'] ?>'), <?= $model['id'] ?>, 'loading_fact')"
                                >
                                    <i class="fa fa-check" aria-hidden="true"></i>
                                </button>
                            </div>

                        </td>
                        <td class="align-middle text-center">
                            <div class="input-group">
                                <?= Html::input(
                                    'number',
                                    "temperature",
                                    $model['temperature'],
                                    [
                                        'class' => 'form-control border border-secondary border-3',
                                        'onchange' => 'validateInput(this); changeTask(this, ' . $model['id'] . ', "temperature")',
                                        'step' => 1,
                                        'min' => 1
                                    ]);
                                ?>
                                <button class="btn btn-success" type="button" id="button-addon2" ><i class="fa fa-check"

                                                                                                     aria-hidden="true"></i>
                                </button>
                            </div>

                        </td>
                        <td class="align-middle text-center">


                            <? if ($model->stoves_id) { ?>
                                <?= \backend\models\db\Stoves::find()->select('name')->where(['id' => $model->stoves_id])->scalar(); ?>
                            <? } else { ?>

                                <?php

                                if ($model->is_duplicate) {
                                    $complexes = \backend\models\db\Complexes::find()->select(['id', 'name'])->all();
                                } else {
                                    $complexes = \backend\models\db\Complexes::find()->select(['id', 'name'])->where(['id' => $model->complex_id])->all();
                                }

                                foreach ($complexes as $complex) {
                                    ?>
                                    <h5><?= $complex['name']; ?></h5>

                                    <div class="d-flex mb-2">
                                        <?php foreach (\backend\models\db\Stoves::find()->where(['complex_id' => $complex->id])->all() as $stove) { ?>
                                            <div class="flex-fill ps-1 pe-1">
                                                <a href="#" class="btn btn-primary w-100"
                                                   onclick="selectStove(this, <?= $model['id']; ?>, <?= $stove->id; ?>);"
                                                   id="option<?= $stove->id; ?>" autocomplete="off"/>
                                                <?= $stove->name; ?>
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <?php
                                }
                                ?>


                            <? } ?>

                        </td>
                        <? if ($model->stoves_id) { ?>
                            <td class="align-middle text-center">
                                <div class="d-flex">
                                    <a href="#"
                                       class="btn btn-danger w-100 <?= (
                                           $model['status'] === PlannedTask::STOVE_ERROR or
                                           $model['status'] === PlannedTask::FINISHED_SUCCESS or
                                           $model['status'] === PlannedTask::FINISHED_WITH_DEVIATION
                                       ) ? 'disabled' : '' ?>"
                                        <?= $model['status'] === PlannedTask::STOVE_ERROR ? 'onclick="return false;"' : 'onclick="break_stove(' . $model['id'] . ');"'; ?>>
                                        Неисправность
                                    </a>
                                </div>
                            </td>
                        <? } ?>
                    </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<script>

    function validateInput(input) {
        if (input.value < 0) {
            input.value = 0; // Сбрасываем отрицательные значения
        }
    }
    function changeTask(_obj, current_id, parameter) {
        Swal.fire({
            title: 'Подтвердите действие',
            text: "Вы уверены, что хотите сохранить изменения?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#28a745', // Зеленая кнопка
            cancelButtonColor: '#d33',     // Красная кнопка
            confirmButtonText: 'Да, сохранить',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "POST",
                    url: "/tasks/update-task-parameter",
                    data: {
                        id: current_id,
                        parameter: parameter,
                        value: _obj.value
                    }
                }).done(function (data) {
                    Swal.fire(
                        'Успех!',
                        'Изменение сохранено.',
                        'success'
                    ).then((result) => {
                        location.reload();
                    });

                }).fail(function () {
                    Swal.fire(
                        'Ошибка!',
                        'Не удалось сохранить изменения.',
                        'error'
                    );
                });
            }
        });
    }


    function selectStove(_obj, task_id, stove_id) {


        Swal.fire({
            title: "Подтверждение",
            text: "Подтвердите выбор печи",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Да",
            cancelButtonText: "Отмена"
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    method: "POST",
                    url: "/tasks/stove-select",
                    data: {
                        task_id: task_id,
                        stove_id: stove_id
                    }
                }).done(function (data) {
                    location.reload();
                });

            } else {
                return false;
            }
        });

    }

    function break_stove(task_id) {

        Swal.fire({
            title: "Неисправность печи",
            text: "Подтвердите факт неисправности печи.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Да",
            cancelButtonText: "Отмена"
        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    method: "POST",
                    url: "/tasks/stove-break",
                    data: {
                        id: task_id
                    }
                }).done(function (data) {
                    // location.reload();
                });

            } else {
                return false;
            }
        });

    }


</script>
