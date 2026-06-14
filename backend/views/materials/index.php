<?php

use yii\bootstrap5\Html;
use \yii\grid\ActionColumn;


/** @var yii\web\View $this */

$this->title = 'Материалы';
?>
<div class="site-index">
    <h4><?=$this->title;?></h4>
    <div class="body-content">
        <div class="row">


            <div class="col-md-6">
                <?= Html::a('Добавить материал', '/materials/create', ['class' => 'btn btn-success w-100 mb-2 ']); ?>
            </div>
            <div class="col-md-6">
                <?= Html::a('Назад', '/', ['class' => 'btn btn-warning ms-2 w-100']); ?>
            </div>


            <div class="table-responsive-- table-float-header">

            <? echo \yii\grid\GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'columns' => [
                    [
                        'attribute' => 'id',
                        'label' => 'ID',
                        'contentOptions' => ['style' => 'width:50px;'],
                    ],
                    [
                        'attribute' => 'name',
                        'label' => 'Название',
                    ],
                    [
                        'attribute' => 'percentage_of_carbon_monoxide',
                        'label' => 'Процент угара ',
                    ],
                    [
                        'class' => ActionColumn::class,
                        'template' => '{update} {delete}'
                    ],
                ],
                'layout' => "{items}\n{pager}\n{summary}",
                'summary'=>'Показано <b>{begin}</b>-<b>{end}</b> из <b>{totalCount}</b>.',
            ]); ?>
            </div>

        </div>
    </div>
</div>

