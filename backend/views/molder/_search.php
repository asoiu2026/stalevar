<?php

use kartik\date\DatePicker;
use \yii\helpers\Html;

?>

<?=Html::beginForm([$this->context->action->id], 'get', ['class' => 'filter-form']); ?>
    <div class="row">

        <div class="col-md-12 mb-2">
            <?= DatePicker::widget([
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
            ]);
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

    var complex_tab = $('.complex-nav-link.active')[0];
    var complex_id = $(complex_tab).attr('data-val')
    var date = getDateStr(e.date);

    window.location.href = '/molder/index?complex_id='+complex_id+'&date='+date;

}

</script>
