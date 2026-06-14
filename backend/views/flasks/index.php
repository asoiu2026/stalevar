<?php

use backend\models\db\Flasks;
use yii\bootstrap5\Html;
use \yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */

$this->title = 'Опоки';
?>
<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">

            <div class="col-md-6">
                <?= Html::a('Добавить опоку', '/flasks/create', ['class' => 'btn btn-success w-100 mb-2 ']); ?>
            </div>
            <div class="col-md-6">
                <?= Html::a('Назад', '/', ['class' => 'btn btn-warning ms-2 w-100']); ?>
            </div>

            <div class="table-responsive-- table-float-header">
                <?php

                $template = '{update} {delete}';
                if (Yii::$app->authManager->checkAccess(Yii::$app->user->identity->id, 'molder')) {
                    $template = '{update}';
                }
                ?>

                <? echo \yii\grid\GridView::widget([
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'columns' => [
                        [
                            'attribute' => 'id',
                            'label' => 'ID',
                            'contentOptions' => ['style' => 'width:50px;'],
                            'filter' => false
                        ],
                        [
                            'attribute' => 'name',
                            'label' => 'Название',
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
                            'class' => ActionColumn::class,
                            'template' => $template
                        ],
                    ],
                    'layout' => "{items}\n{pager}\n{summary}",
                    'summary' => 'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
                ]); ?>
            </div>

        </div>
    </div>
</div>

