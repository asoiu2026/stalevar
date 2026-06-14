<?php

use \yii\grid\ActionColumn;
use \backend\models\db\Materials;
use \yii\helpers\ArrayHelper;
use \yii\helpers\Html;
use \backend\models\db\PlannedTaskDetail;
use backend\models\db\PlannedTask;


/** @var yii\web\View $this */

$this->title = 'Плановые задания';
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
                <?= $this->render('_search', ['date' => $date]); ?>
                <div class="tab-content" id="pills-tabContent">

                    <?php $i = 1;
                    foreach ($complexes as $complex) {

                        $current_complex_id = Yii::$app->request->get('complex_id', 1);

                        $active = ($i == $current_complex_id) ? 'show active' : '';
                        $i++; ?>

                        <div class="tab-pane fade <?= $active; ?>" id="complex<?= $complex['id']; ?>" role="tabpanel"
                             aria-labelledby="complex<?= $complex['id']; ?>-tab">

                            <? if ($complex['isSend']) { ?>
                                <span class="badge bg-warning text-dark mb-2">Плановое задание отправлено</span>
                            <? } ?>

                            <?

                            $editVisible = true;
                            if ($complex['isSend']) $editVisible = false;
                            if (Yii::$app->user->can('molder')) $editVisible = false;
                            if (\Yii::$app->user->can('admin')) $editVisible = true;

                            ?>

                            <? echo \yii\grid\GridView::widget([
                                'dataProvider' => $complex['dataProvider'],
                                'filterModel' => null, //$complex['searchModel'],
                                'columns' => [
                                    [
                                        'attribute' => 'id',
                                        'contentOptions' => ['style' => 'width:50px; vertical-align: middle;'],
                                    ],
                                    [
                                        'attribute' => 'date',
                                        'contentOptions' => ['style' => 'vertical-align: middle;'],
                                    ],
                                    [
                                        'attribute' => 'status',
                                        'label' => 'Статус',
                                        'content' => function ($model) {
                                            return '<span class="badge bg-' . PlannedTask::getLabels($model->status) . '">' . PlannedTask::getStatuses($model->status);
                                        }
                                    ],
                                    [
                                        'attribute' => 'creator.name',
                                        'label' => 'Постановщик',
                                        'content' => function ($model) {
                                            return $model->creator ? ($model->creator->username) : '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'assignee.name',
                                        'label' => 'Исполнитель',
                                        'content' => function ($model) {
                                            return $model->assignee ? ($model->assignee->username) : '-';
                                        }
                                    ],
                                    [
                                        'attribute' => 'material.name',
                                        'label' => 'Материал',
                                        'content' => function ($model) use ($complex) {

                                            $widget = Html::dropDownList(
                                                "select-material-" . $model->material_id,
                                                $model->material_id,
                                                ArrayHelper::map(Materials::find()->asArray()->all(), 'id', 'name'),
                                                [
                                                    'class' => 'form-select',
                                                    'onchange' => 'changeTask(this, "material_id")',
                                                    'disabled' => \Yii::$app->user->can('molder') || (!(!$complex['isSend'] || \Yii::$app->user->can('admin')))
                                                ]);

                                            return $widget;
                                        },
                                    ],
                                    [
                                        'attribute' => 'details',
                                        'label' => 'Детали',
                                        'content' => function ($model) use ($complex) {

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

                                            return implode(', ', $detailsArray);
                                        },
                                    ],
                                    [
                                        'attribute' => 'count_bush',
                                        'content' => function ($model) use ($complex) {

                                            $widget = Html::input(
                                                'integer',
                                                "select-bushes-" . $model->id,
                                                $model->count_bush,
                                                [
                                                    'class' => 'form-control select-bushes-' . $model->id,
                                                    'onchange' => 'changeTask(this, "count_bush")',
                                                    'disabled' => \Yii::$app->user->can('molder') || (!(!$complex['isSend'] || \Yii::$app->user->can('admin')))
                                                ]);

                                            return $widget;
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
                                        'template' => '{update} {delete}',
                                        'contentOptions' => ['style' => 'vertical-align: middle; width:90px; text-align: center; white-space: normal;'],
                                        'visible' => $editVisible
                                    ],
                                    [
                                        'class' => ActionColumn::class,
                                        'template' => '{up} {down}', // <-- your custom action's name
                                        'buttons' => [
                                            'up' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-angle-up"></i>', '#', ['onclick' => "update_priority(this, $model->id, 'up'); return false;"]);
                                            },
                                            'down' => function ($url, $model, $key) {
                                                return \yii\helpers\Html::a('<i class="fa fa-angle-down"></i>', '#', ['onclick' => "update_priority(this, $model->id, 'down'); return false;"]);
                                            },
                                        ],
                                        'visible' => $editVisible,
                                        'contentOptions' => ['style' => 'vertical-align: middle; width:60px; text-align: center; white-space: normal;'],

                                    ]
                                ],
                                'layout' => "{items}\n{pager}",//\n{summary}",
                                'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                            ]);

                            ?>

                            <? if ((!$complex['isSend'] || \Yii::$app->user->can('admin'))) { ?>

                                <? if (!\Yii::$app->user->can('molder')) { ?>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <?= \yii\helpers\Html::a('<i class="fa fa-plus"></i> Добавить задание (' . $complex['name'] . ')', '/master/create?complex_id=' . $complex['id'] . '&date=' . $date, ['class' => 'btn btn-success btn-lg btn-block w-100 mb-2 ']); ?>
                                        </div>
                                        <div class="col-md-6">
                                            <?= \yii\helpers\Html::a('<i class="fa fa-check"></i> Отправить (' . $complex['name'] . ')', '/master/send?complex_id=' . $complex['id'] . '&date=' . $date, ['class' => 'btn btn-info btn-lg btn-block w-100 mb-2 ']); ?>
                                        </div>
                                    </div>

                                <? } ?>

                            <? } ?>

                        </div>


                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    function updateURLParameter(url, param, paramVal) {
        var newAdditionalURL = "";
        var tempArray = url.split("?");
        var baseURL = tempArray[0];
        var additionalURL = tempArray[1];
        var temp = "";
        if (additionalURL) {
            tempArray = additionalURL.split("&");
            for (var i = 0; i < tempArray.length; i++) {
                if (tempArray[i].split('=')[0] != param) {
                    newAdditionalURL += temp + tempArray[i];
                    temp = "&";
                }
            }
        }
        var rows_txt = temp + "" + param + "=" + paramVal;
        var newURL = baseURL + "?" + newAdditionalURL + rows_txt;
        window.history.replaceState('', '', newURL);
        return true;
    }


    function update_priority(_obj, id, direction) {

        var tr = $(_obj).closest('tr');

        if (direction == 'up') {
            var tr2exchange = $(tr).prev();
            $(tr).insertBefore(tr2exchange);
        } else if (direction == 'down') {
            var tr2exchange = $(tr).next();
            $(tr).insertAfter(tr2exchange);
        }

        if ($(tr2exchange).length) {

            var current_id = tr.attr('data-key');
            var neighbour_id = tr2exchange.attr('data-key');

            $.ajax({
                method: "POST",
                url: "/master/priority-exchange",
                data: {current_id: current_id, neighbour_id: neighbour_id}
            }).done(function (msg) {

            });
        }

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