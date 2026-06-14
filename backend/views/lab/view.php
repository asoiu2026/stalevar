<?php

use \backend\helpers\CommonHelper;
use backend\models\db\PlannedTaskDetail;
use yii\bootstrap5\ActiveForm;
use yii\grid\ActionColumn;
use yii\helpers\Html;
use \backend\models\db\PlannedTask;

/** @var yii\web\View $this */

$this->title = 'Карта плавки';

?>

<div class="site-index">

    <h4>Карта плавки (ID <?= $model['id']; ?>)</h4>
    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
             role="alert">
            <?= $message ?>
        </div>
    <?php endforeach; ?>
    <div class="card mb-2">
        <div class="card-body">

            <h2>
                <span class="badge bg-<?= PlannedTask::getLabels($model['status']); ?>"><?= PlannedTask::getStatuses($model['status']); ?></span>
            </h2>

            <div class="row">
                <div class="col-md-6">

                    <ul class="list-group mb-2">
                        <li class="list-group-item">
                            <strong>Материал:</strong> <?= $model['material']['name']; ?>
                        </li>
                        <li class="list-group-item">
                            <strong>Дата:</strong> <?= $model['date']; ?>
                        </li>
                        <li class="list-group-item">


                            <table class="w-100">

                                <tr>
                                    <th>Кусты</th>
                                    <th class="text-end">Номер</th>
                                </tr>

                                <?

                                $details = PlannedTaskDetail::find()
                                    ->with('detail')
                                    ->where([
                                        'task_id' => $model->id,
                                    ])
                                    ->all();

                                $detailsArray = [];
                                foreach ($details as $detail) {

                                    ?>

                                    <tr>
                                        <td><?= $detail->detail->name ?></td>
                                        <td class="text-end"><?= $detail->number_bush ?></td>
                                    </tr>

                                <? } ?>
                            </table>
                        </li>
                    </ul>

                </div>
                <div class="col-md-6">

                    <ul class="list-group mb-2">
                        <li class="list-group-item"><strong>№ плавки:</strong>

                            <?= PlannedTask::getNumber($model->id); ?>

                        </li>
                        <li class="list-group-item"><strong>Количество деталей в
                                кусте:</strong> <?= $model['count_details_bush']; ?></li>
                        <li class="list-group-item"><strong>Количество кустов:</strong> <?= $model['count_bush']; ?>
                        </li>
                        <li class="list-group-item"><strong>Мин вес плавки, кг:</strong> <?= $model['min_weight']; ?>
                        </li>
                        <li class="list-group-item"><strong>Необходимо загрузить,
                                кг:</strong> <?= PlannedTask::getNeedWeight($model['min_weight'], $material->percentage_of_carbon_monoxide); ?>
                        </li>
                        <li class="list-group-item"><strong>Факт загрузки, кг:</strong> <?= $model['loading_fact']; ?>
                        </li>
                        <li class="list-group-item"><strong>Температура слива, С:</strong> <?= $model['temperature']; ?>
                        </li>
                        <?php if (isset($stove['name'])) { ?>
                            <li class="list-group-item"><strong>Печь:</strong> <?= $stove['name']; ?></li>
                        <?php } ?>
                    </ul>

                </div>
            </div>


            <?php

            if (
                in_array($model->status, [
                    PlannedTask::LAB_RESEARCH,
                    PlannedTask::LAB_COMPLETED_BAD,
                    PlannedTask::LAB_COMPLETED_GOOD,
                    PlannedTask::LAB_ALLOW,
                ])
            ) { ?>


                <?php if (!in_array($model->status, [
                    PlannedTask::LAB_COMPLETED_GOOD,
                ])) { ?>
                    <?= Html::button('<i class="fa fa-check"></i> Проба принята', [
                        'class' => 'btn btn-primary btn-lg btn-block swal-confirm mb-4 me-4',
                        'data-url' => '/lab/change-status?id=' . $model->id . '&status=' . PlannedTask::LAB_COMPLETED_GOOD,
                        'data-message' => 'Подтвердите действие',
                    ]); ?>

                    <?= Html::button('<i class="fa fa-remove"></i> Проба не принята', [
                        'class' => 'btn btn-danger btn-lg btn-block swal-confirm mb-4 me-4',
                        'data-url' => '/lab/change-status?id=' . $model->id . '&status=' . PlannedTask::LAB_COMPLETED_BAD,
                        'data-message' => 'Подтвердите действие',
                    ]); ?>
                <?php } ?>

                <?php if (in_array($model->status, [
                    PlannedTask::LAB_COMPLETED_GOOD,
                ])) { ?>
                    <?= Html::button('<i class="fa fa-check"></i> Разрешить разлив', [
                        'class' => 'btn btn-success btn-lg btn-block swal-confirm mb-4 me-4',
                        'data-url' => '/lab/change-status?id=' . $model->id . '&status=' . PlannedTask::LAB_ALLOW,
                        'data-message' => 'Подтвердите действие',
                    ]); ?>

                    <?= Html::button('<i class="fa fa-check"></i> Разрешить разлив с отклонением', [
                        'class' => 'btn btn-dark btn-lg btn-block swal-confirm mb-4 me-4',
                        'data-url' => '/lab/change-status?id=' . $model->id . '&status=' . PlannedTask::LAB_ALLOW_WITH_DEVIATION,
                        'data-message' => 'Подтвердите действие',
                    ]); ?>

                    <?= Html::button('<i class="fa fa-check"></i> Разлив по изложницам', [
                        'class' => 'btn btn-info btn-lg btn-block swal-confirm mb-4 me-4',
                        'data-url' => '/lab/change-status?id=' . $model->id . '&status=' . PlannedTask::DRAINING_IN_MOLDS,
                        'data-message' => 'Подтвердите действие',
                    ]); ?>
                <?php } ?>

            <?php } ?>

        </div>
    </div>

    <?php //if (in_array($model->status, [PlannedTask::LAB_ALLOW_WITH_DEVIATION, PlannedTask::LAB_ALLOW])) { ?>

        <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]) ?>

        <?= $form->field($uploadModel, 'xlsFile')->fileInput()->label('Файл пробы (xls)') ?>
        <?= $form->field($uploadModel, 'task_id')->hiddenInput([
            'value' => $id
        ])->label(false); ?>

        <button class="form-control btn btn-primary">Загрузить</button>

        <?php ActiveForm::end() ?>
    <? //} ?>
    <hr/>

    <h4>Пробы</h4>

    <div class="body-content">
        <?php
        foreach ($samples as $sample) {
            $int_sample = $sample['data'];
            ?>

            <div class="row">

                <?= \backend\widgets\Sample::widget([
                    'sample' => $sample,
                    'chemicalElements' => $chemicalElements,
                    'allModels' => $allModels,
                    'int_sample' => $int_sample,
                    'model' => $model
                ]); ?>

            </div>

            <?php break;
        } ?>

        <? if (count($samples) >= 2) { ?>

            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                            Показать архивные
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne"
                         data-bs-parent="#accordionFlushExample">
                        <div class="accordion-body">

                            <?php
                            $i = 1;
                            foreach ($samples as $sample) {
                                $int_sample = $sample['data'];
                                if ($i == 1) {
                                    $i++;
                                    continue;
                                }
                                ?>

                                <?= \backend\widgets\Sample::widget([
                                    'sample' => $sample,
                                    'chemicalElements' => $chemicalElements,
                                    'allModels' => $allModels,
                                    'int_sample' => $int_sample,
                                    'model' => $model
                                ]); ?>

                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>

    <?=
    $comments = \yii2mod\comments\widgets\Comment::widget([
        'model' => $model,
    ]);
    ?>

</div>

<script>

    function changeTask(_obj, current_id, parameter) {

        $.ajax({
            method: "POST",
            url: "/master/update-task-parameter",
            data: {
                id: current_id,
                parameter: parameter,
                value: _obj.value
            }
        }).done(function (data) {

        });
    }

    document.currentStatusData = {
        'item_id': <?=$model['id'];?>,
        'status_id': <?=$model['status'];?>
    };
</script>