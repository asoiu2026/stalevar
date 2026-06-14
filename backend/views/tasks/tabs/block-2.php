<?php
use \backend\widgets\ModifierWidget;
?>

<div class="tab-pane fade <? if (Yii::$app->request->get('tab_name') == 'block-2') { ?>show active<? } ?>"
     id="block-2" role="tabpanel" aria-labelledby="pills-profile-tab">

    <div id="modifier-wrapper">

        <form action="/tasks/savemod/<?= $model['id']; ?>" method="POST" id="modifier_form"
              onsubmit='$("#widget_cache").val( $("#modifier_form").html() ); return true;'>

            <? if ($modifiers && $sampleRecord->widget_cache) { ?>
                <?= $sampleRecord->widget_cache; ?>
            <? } else { ?>

                <input name="widget_cache" id="widget_cache" type="hidden" value=""/>

                <?= ModifierWidget::widget([
                    'model' => $model,
                ]); ?>



            <? } ?>

        </form>

    </div>

</div>


<script>

    function prepareModifierList(chemicalElement_id, task_id, sample_id, step, total_mass) {

        document.current_chemicalElement_id = chemicalElement_id;
        document.current_task_id = task_id;
        document.sample_id = sample_id;

        $('#modifier-calculator-step-' + step + ' .modificator-td').removeClass('border border-2 border-success');
        $('#modifier-calculator-step-' + step + ' .modificator-td-' + chemicalElement_id).addClass('border border-2 border-success');

        $.ajax({
            method: "POST",
            dataType: 'html',
            url: "/tasks/prepare-modifier-list",
            data: {
                chemicalElement_id: chemicalElement_id,
                task_id: task_id,
                sample_id: sample_id,
                step: step,
                // modifier_id: modifier_id,
                mass: total_mass
            }
        }).done(function (data) {

            for (var i = step; i <= 99; i++) {
                var blockToRemove = $("#modifiers-selector-widget-" + i);
                if (!blockToRemove.length) break;
                $("#modifiers-selector-widget-" + i).remove();
            }

            var modifier_container = $("#modifiers-selector-widgets");
            var modifier_selector_id = "modifiers-selector-widget-" + step + "";
            if (!$('#'+modifier_selector_id).length) {
                $(modifier_container).append('<div class="border-bottom" id="'+modifier_selector_id+'"></div>');
            }
            $("#"+modifier_selector_id).html(data);

        });

    }

    function apply_modifier(modifier_id, step, current_chemicalElement_id, sample_id, mass, _obj) {

        var current_task_id = <?=$model['id'];?>; // good

        set_modifier(current_chemicalElement_id, current_task_id, sample_id, modifier_id, step, mass);

        $(_obj).closest('div').find('a').removeClass(['btn-success']);
        $(_obj).addClass('btn-success');

    }

    ////////////////////////////////////////////////////////////////////////////////////////////////

    function set_modifier_element(chemicalElement_id) {
        document.chemicalElement_id = chemicalElement_id;
    }

    function set_modifier(chemicalElement_id, task_id, sample_id, modifier_id, step, mass) {

        if (!chemicalElement_id) {
            chemicalElement_id = document.chemicalElement_id;
        }

        // modifier widget buttons
        $('#modifiers-selector-widget-' + step + ' a').removeClass('active');
        $('#modifier-' + modifier_id).addClass('active');

        // modifier buttons
        $('#modifier-calculator-step-' + step + ' .modificator-td').removeClass('bg-info');
        $('#modifier-calculator-step-' + step + ' .modificator-td-' + chemicalElement_id).addClass('bg-info');

        $.ajax({
            method: "POST",
            dataType: 'html',
            url: "/tasks/calc-modifier",
            data: {
                chemicalElement_id: chemicalElement_id,
                task_id: task_id,
                sample_id: sample_id,
                modifier_id: modifier_id,
                mass: mass,
                step: step
            }
        }).done(function (data) {
            removeModifier(step + 1);
            $("#modifier-table").append(data);
        });

    }

    function removeModifier(step, shift = 0) {

        for (var i = step; i <= 99; i++) {
            var blockToRemove = $("#modifier-calculator-step-" + i);
            if (!blockToRemove.length) break;
            $(blockToRemove).remove();

            $("#modifiers-selector-widget-" + (i-shift)).remove();


        }

        console.log("#modifier-calculator-step-"+ (step-1));

        $("#modifier-calculator-step-"+ (step-1)).find(".bg-info").removeClass("bg-info");
        $("#modifier-calculator-step-"+ (step-1)).find(".border-success").removeClass(["border-success", "border", "border-2"]);

    }

    /*
        $('#modifier_form').on('submit', function() {


            var html_data = $('#modifier_form').html();

            $("#widget_cache").val(html_data);


            return false;
        });



        $('#modifier_submit').on('click',function() {

            var html_data = $('#modifier_form').html();

            alert(html_data);

            return false;

            $('#modifier_form').submit();

        });

         */

</script>
