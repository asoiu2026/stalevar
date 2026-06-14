


<div class="table-responsive p-2 mb-2
    <? if ($sample['is_final']) { ?>bg-warning<? } ?>
    <? if ($sample['is_mech']) { ?>bg-info<? } ?>
    ">


    <?php

    if (in_array($model->status, [
            \backend\models\db\PlannedTask::FINISHED_SUCCESS,
            \backend\models\db\PlannedTask::FINISHED_WITH_DEVIATION,
            \backend\models\db\PlannedTask::DRAINING_IN_MOLDS,
    ])) { ?>

        <?php if ($sample['is_final']) { ?>
            <h5>Финальная проба</h5>
        <? } ?>

        <?php if ($sample['is_mech']) { ?>
            <h5>Проба мех. образца</h5>
        <? } ?>



        <?php if (!$sample['is_final']) { ?>
            <a href="/lab/final/<?= $sample['task_id']; ?>?is_final=1&sample_id=<?= $sample['sample_id']; ?>"
               class="btn btn-warning mb-2">Сохранить как финальную</a>
        <?php } else { ?>
            <a href="/lab/final/<?= $sample['task_id']; ?>?is_final=0&sample_id=<?= $sample['sample_id']; ?>"
               class="btn btn-danger mb-2">Убрать статус финальной</a>
        <?php } ?>

        <?php if (!$sample['is_mech']) { ?>
            <a href="/lab/mech/<?= $sample['task_id']; ?>?is_mech=1&sample_id=<?= $sample['sample_id']; ?>"
               class="btn btn-info mb-2">Сохранить как пробу мех. образца</a>
        <?php } else { ?>
            <a href="/lab/mech/<?= $sample['task_id']; ?>?is_mech=0&sample_id=<?= $sample['sample_id']; ?>"
               class="btn btn-danger mb-2">Убрать статус пробы мех. образца</a>
        <?php } ?>

    <?php } ?>


    <?php
    if (Yii::$app->user->can('admin')){
    ?>
    <p>
        <a href="<?= \yii\helpers\Url::to(['lab/delete-sample', 'id' => $sample['sample_id'], 'task_id' => $sample['task_id']]) ?>"
           class="btn btn-danger"
           data-confirm="Вы уверены, что хотите удалить эту пробу?"
           data-method="post">
            Удалить пробу
        </a>
    </p>
    <?php } ?>
    <table class="table">
        <thead>
        <tr>
            <th scope="col">Плавка номер №<?php echo $sample['name']; ?></th>
            <?php foreach ($chemicalElements as $chemicalElement) { ?>
                <th scope="col"><?= $chemicalElement->name; ?></th>
            <?php } ?>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>Норма</td>
            <?php foreach ($chemicalElements as $chemicalElement) { ?>
                <?php
                $class = 'bg-secondary';
                if (isset($allModels[$chemicalElement->id]['max'])) {
                    $class = '';
                }
                ?>
                <td class="<?= $class; ?>">
                    <?= $allModels[$chemicalElement->id]['min']; ?>-<?= $allModels[$chemicalElement->id]['max']; ?>
                </td>
            <?php } ?>
        </tr>
        <tr>
            <td>Факт</td>
            <?php foreach ($chemicalElements as $chemicalElement) {

                $class = '';
                if (!isset($allModels[$chemicalElement->id]['max'])) {
                    $class = 'bg-secondary';
                } else if (isset($int_sample[$chemicalElement->id])) {
                    $class = 'bg-success';
                    if ($int_sample[$chemicalElement->id] < $allModels[$chemicalElement->id]['min']) {
                        $class = 'bg-warning';
                    } else if ($int_sample[$chemicalElement->id] > $allModels[$chemicalElement->id]['max']) {
                        $class = 'bg-danger';
                    }
                }

                ?>
                <td class="<?= $class; ?>"><?= $int_sample[$chemicalElement->id] ?? '-'; ?></td>
            <?php } ?>
        </tr>
        </tbody>
    </table>
</div>