<?php

use \yii\grid\ActionColumn;

/** @var yii\web\View $this */

$this->title = 'Карта плавки';
?>


<div class="site-index">
    <h4>Карта плавки</h4>
    <div class="body-content">
        <div class="row">
            <div class="table-responsive">
                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => null, //$complex['searchModel'],
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                            'visible' => false,
                        ],
                        [
                            'attribute' => 'material.name',
                            'label' => 'Материал',
                        ],
                        [
                            'attribute' => 'detail.name',
                            'label' => 'Деталь',
                        ],
                        [
                            'attribute' => 'count_details_bush',
                            'label' => 'Количество деталей в кусте',
                            'visible' => false
                        ],
                        [
                            'attribute' => 'count_bush',
                            'label' => 'Количество кустов',
                        ],
                        [
                            'attribute' => 'min_weight',
                            'label' => 'Мин вес плавки кг',
                        ],
                        [
                            'attribute' => 'min_weight',
                            'label' => 'Мин вес плавки кг',
                        ],
                        [
                            'class' => ActionColumn::class,
                            'template' => '{update} {delete} {view}'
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
                            ]

                        ]


                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]);

                ?>
            </div>

        </div>
    </div>
    <h4>Химический состав плавки</h4>
    <div class="body-content">
        <div class="row">
            <div class="table-responsive">
                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => null, //$complex['searchModel'],
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                        ],
                        [
                            'attribute' => 'material.name',
                            'label' => 'Материал',
                        ],
                        [
                            'attribute' => 'detail.name',
                            'label' => 'Деталь',
                        ],
                        [
                            'attribute' => 'count_details_bush',
                            'label' => 'Количество деталей в кусте',
                        ],
                        [
                            'attribute' => 'count_bush',
                            'label' => 'Количество кустов',
                        ],
                        [
                            'attribute' => 'min_weight',
                            'label' => 'Мин вес плавки кг',
                        ],
                        [
                            'class' => ActionColumn::class,
                            'template' => '{update} {delete} {view}'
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
                            ]

                        ]


                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]);
                ?>
            </div>
        </div>
    </div>
    <h4>Химический состав модификатора</h4>
    <div class="body-content">
        <div class="row">
            <div class="table-responsive">
                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => null, //$complex['searchModel'],
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                        ],
                        [
                            'attribute' => 'material.name',
                            'label' => 'Материал',
                        ],
                        [
                            'attribute' => 'detail.name',
                            'label' => 'Деталь',
                        ],
                        [
                            'attribute' => 'count_details_bush',
                            'label' => 'Количество деталей в кусте',
                        ],
                        [
                            'attribute' => 'count_bush',
                            'label' => 'Количество кустов',
                        ],
                        [
                            'attribute' => 'min_weight',
                            'label' => 'Мин вес плавки кг',
                        ],
                        [
                            'class' => ActionColumn::class,
                            'template' => '{update} {delete} {view}'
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
                            ]

                        ]


                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]);
                ?>
            </div>
        </div>
    </div>
</div>