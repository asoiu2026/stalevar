<?php

use kartik\date\DatePicker;
use kartik\daterange\DateRangePicker;
use \yii\helpers\Html;

?>

<?=Html::beginForm([$this->context->action->id], 'get', ['class' => 'filter-form']); ?>
    <div class="row">

        <div class="col-md-12 mb-2">

            <?= DateRangePicker::widget([
                'id' => 'date-range',
                'name' => 'date',
                'value' =>
                    Yii::$app->request->get('startDate', $startDate) .
                    ' - ' .
                    Yii::$app->request->get('endDate', $endDate),
                'convertFormat' => true,
                'includeMonthsFilter' => true,
                'disabled' => false,
                'pluginOptions' => [
                    'locale' => ['format' => 'Y-m-d'],
                    'autoclose' => true,
                    'todayBtn' => true,
                    'todayHighlight' => true,
                ],
                'pluginEvents' => [
                    "apply.daterangepicker" => "function(ev, picker) {
                        dataRangeChange(picker);
                    }",
                    "show.daterangepicker" => "function(ev, picker) { picker.autoUpdateInput = true; }",
                ],
            ]) ?>



            <? /* = DatePicker::widget([
                'name' => "date",
                'type' => DatePicker::TYPE_COMPONENT_PREPEND,
                'value' => $date,
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true,
                ],
                'pluginEvents' => [
                    'changeDate' => "function(e) { dataRangeChange(e); }",
                ]
            ]);*/
            ?>
        </div>

        <!--
        <div class="col-md-2">
            <?//=Html::submitButton('<i class="fa fa-eye" aria-hidden="true"></i> Показать',['class' => 'btn btn-success btn-md btn-block w-100 mb-2 ']) ?>
        </div>
        --->

    </div>
<?=Html::endForm(); ?>

<script>

function getDateStr(date) {
    const year = date.getFullYear()
    const month = (date.getMonth() + 1 < 10 ? '0' : '') + (date.getMonth() + 1)
    const day = (date.getDate() + 1 <= 10 ? '0' : '') + (date.getDate()) //date.getDate();
    return year + '-' + month + '-' + day;
}

function dataRangeChange(e) {

    console.log('Дата изменена:', e.startDate.format('YYYY-MM-DD'), e.endDate.format('YYYY-MM-DD'));

    let startDate = e.startDate.format('YYYY-MM-DD');
    let endDate = e.endDate.format('YYYY-MM-DD');

    var complex_tab = $('.complex-nav-link.active')[0];
    var complex_id = $(complex_tab).attr('data-val')

    window.location.href = '/master/index?complex_id='+complex_id+'&startDate='+startDate+'&endDate='+ endDate;

    return;

    var complex_tab = $('.complex-nav-link.active')[0];
    var complex_id = $(complex_tab).attr('data-val')
    var date = getDateStr(e.date);

    window.location.href = '/master/index?complex_id='+complex_id+'&date='+date;
}

</script>

<style>
    .today {
        color: #000;
        background-color: #ffdb99;
        border-color: #ffb733;
    }
</style>