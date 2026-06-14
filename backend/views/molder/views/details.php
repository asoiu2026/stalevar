<?php

use backend\models\db\Events;
use backend\models\db\PlannedTask;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\grid\ActionColumn;
use \backend\models\db\Flasks;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

?>
        <h2>
            <span class="badge bg-<?= PlannedTask::getLabels($task['status_molding']); ?>"><?= PlannedTask::getStatuses($task['status_molding']); ?></span>
        </h2>

<?php

$widget = new \backend\widgets\StatusWidget();
$dta = $widget->renderButtons(
        'molder',
        $task->status_molding,
        '/molder/change-status?id='.$task->id
);

?>


        <?php if ($task->status_molding === PlannedTask::SENT_FOR_MOLDING) { ?>
            <?= Html::button('Начать формовку', [
                'class' => 'btn btn-success btn-lg btn-block swal-confirm',
                'data-url' => '/molder/change-status?id=' . $task->id . '&status=' . PlannedTask::FORMING_PROGRESS,
                'data-message' => 'Начать формовку',
            ]); ?>
        <?php } ?>



        <? if (in_array($task->status_molding, [
            PlannedTask::FORMING_PROGRESS,
            PlannedTask::FAIL_AFL,
            PlannedTask::FORMING_ERROR,
            PlannedTask::FORMING_END
        ])) { ?>

            <?= \yii\grid\GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => null,
                //'showFooter' => true,
                'rowOptions' => function ($model, $key, $index, $grid) {
                    return [
                        'class' => 'clickable-row',
                        'data-url' => Url::to(['/molder/update-detail', 'id' => $model->id, 'task_id' => Yii::$app->request->get('id')]),
                        'style' => 'cursor: pointer;',
                    ];
                },
                'columns' => [
                    [
                        'attribute' => 'detail.name',
                        'label' => 'Название',
                    ],
                    [
                        'attribute' => 'flasks.name',
                        'label' => 'Опока',
                    ],
                    [
                        'attribute' => 'number_bush',
                        'label' => 'Номер куста',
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
                        'attribute' => 'detail.weight',
                        'label' => 'Вес',
                        'footer' => Yii::$app->formatter->asDecimal($dataProvider->query->sum('details.weight'), 2),
                    ],
                    [
                        'class' => ActionColumn::class,
                        'template' => '{update}', // Добавили кастомную кнопку
                        'buttons' => [
                            'update' => function ($url, $model, $key) {
                                $url = \yii\helpers\Url::to(['/molder/update-detail', 'id' => $model->id, 'task_id' => Yii::$app->request->get('id')]);
                                return \yii\helpers\Html::a('<i class="fas fa-edit"></i>', $url, [
                                    'class' => 'btn btn-primary btn-sm',
                                    'title' => 'Редактировать',
                                ]);
                            },
                        ],
                        'visibleButtons' => [
                                'update' => function ($model, $key, $index) use ($task) {
                                    return !in_array(
                                            $task->status_molding,
                                            [PlannedTask::FORMING_END, PlannedTask::FAIL_AFL]) and
                                        $model->status == Flasks::STATUS_SUCCESS
                                        ;
                                }
                        ]
                    ],
                ],
                'layout' => "{items}\n{pager}\n{summary}",
                'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
            ]); ?>

            <div class="col">
                <div class="card text-dark bg-light mb-3 mt-3">
                    <div class="card-header">Событие неисправности</div>
                    <div class="card-body">
                        <?php $form = ActiveForm::begin([
                            'action' => ['molder/update-event?id=' . $task->id],
                            'method' => 'post',
                            'options' => ['class' => 'event-form']
                        ]); ?>

                        <?= $form->field($task, 'event_id')->dropDownList(
                            ArrayHelper::map(Events::find()->asArray()->all(), 'id', 'name'),
                            [
                                'class' => 'form-select',
                                'prompt' => 'Выберите событие'
                            ]
                        )->label('Событие'); ?>

                        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>

                        <?php ActiveForm::end(); ?>

                    </div>
                </div>
            </div>


        <?php } ?>
