<?php

use \yii\grid\ActionColumn;
use \backend\models\db\PlannedTask;
use \common\models\User;
use \backend\models\db\Logs;

/** @var yii\web\View $this */

$this->title = 'Отчеты. Действия в системе';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">

            <?
                $systemModels = [
                    'backend\models\db\Plan' => 'Плановое задание',
                    'backend\models\db\PlannedTask' => 'Задача',
                    'common\models\User' => 'Пользователь',
                    'backend\models\db\Samples' => 'Проба',
                    'backend\models\db\PlannedTaskAudio' => 'Звукозапись',
                    'backend\models\db\PlannedTaskModifier' => 'Модификатор',
                    'backend\models\db\Stoves' => 'Печь',
                    'backend\models\db\Flasks' => 'Опока',
                    'backend\models\forms\UserForm' => 'Редактирование профиля',
                    'backend\models\db\Materials' => 'Материал',
                    'backend\models\db\Details' => 'Деталь',
                    'backend\models\db\Modifiers' => 'Модификатор',
                    'backend\models\db\PlannedTaskDetail' => 'Куст',
                ];
            ?>

            <div class="table-responsive">

                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pager' => [
                        'class' => 'yii\bootstrap5\LinkPager'
                    ],
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                        ],
                        [
                            'attribute' => 'action_id',
                            'label' => 'Действие',

                            'filter' => Logs::getStatusList(),
                            'content' => function($model)  {
                                return Logs::getLabels($model->action_id);
                            },
                        ],
                        [
                            'attribute' => 'model',
                            'label' => 'Объект',
                            'filter' => $systemModels,
                            'content' => function($model)  use ($systemModels) {

                                if (isset( $systemModels[$model->model] )) {

                                    $modelDesc = $systemModels[$model->model];

                                    if (method_exists($model->model,'modelName')) {
                                        $object = $model->model::findBase()->where(['id'=> $model->model_id])->one();

                                        //try {
                                            if ($object) {
                                                $modelDesc = $object->modelName();
                                            } else {
                                                $modelDesc = '';
                                            }


                                        //} catch (\Exception $e) {
                                        //    $modelDesc = '';
                                       // }


                                    };

                                    return $modelDesc;

                                } else {
                                    return $model->model;
                                }

                            },
                        ],
                        [
                            'attribute' => 'user_id',
                            'label' => 'Пользователь',
                            'filter' => $users,
                            'content' => function($model)  {
                                return User::find()->where(['id'=>$model->user_id])->one()->username;
                            },
                        ],
                        [
                            'attribute' => 'datetime',
                            'label' => 'Дата',
                            'content' => function($model)  {
                                return substr($model->datetime, 0, 19);
                            },
                        ],
                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary'=>'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]); ?>
            </div>

        </div>
    </div>
</div>