<?php $step = isset($step) ? $step : 0; ?>

<tbody id="modifier-calculator-step-<?=$step;?>"  style="border-top-width: 4px !important;">

    <tr>
        <td colspan="<?=count($chemicalElements)+1;?>">
            Модификатор <?=$modifier->name;?>. <span class="badge bg-primary" > Масса: <?=round($modifier_mass, 4);?> кг. </span>
            <a href="#" class="btn btn-danger btn-sm float-end" onclick='removeModifier(<?=$step;?>, 1); return false;'> Отменить </a>
            <!--<strong>Масса сплава:</strong> <?=round($total_mass, 4);?> кг.-->
            <input type="hidden" name="modifier_parameters[<?=$step;?>][chemical_element_id]" value="<?=$chemical_element_id;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][modifier_id]" value="<?=$modifier['id'];?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][modifier_mass]" value="<?=$modifier_mass;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][material_mass]" value="<?=$total_mass;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][task_id]" value="<?=$task_id;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][data]" value='<?=json_encode($prediction['data']);?>' />
        </td>
    </tr>

    <tr>
        <td>
            Прогноз
        </td>
        <?php foreach ($chemicalElements as $chemicalElement) { ?>
            <?php
            if (isset($material_norm[$chemicalElement->id]['min'])) {
                $inNorm = true;
            } else {
                $inNorm = false;
            }

            $class = '';
            if (isset($prediction['data']['result'][$chemicalElement->name]['predict']) && $inNorm) {
                $class = 'bg-success';
                if ($prediction['data']['result'][$chemicalElement->name]['predict'] < $material_norm[$chemicalElement->id]['min']) {
                    $class = 'bg-warning';
                } else if ($prediction['data']['result'][$chemicalElement->name]['predict'] > $material_norm[$chemicalElement->id]['max']) {
                    $class = 'bg-danger';
                }
            }
            ?>

            <td class="<?= $class; ?>">
                <? if (isset($prediction['data']['result'][$chemicalElement->name])) { ?>
                    <?=number_format($prediction['data']['result'][$chemicalElement->name]['predict'], 4, '.', '')  ?>
                <? } else { ?>
                    -
                <? } ?>
                <?//=$prediction['data']['result'][$chemicalElement->name]['formula']??'';?>
            </td>
        <?php } ?>
    </tr>
    <tr>
        <td class="align-middle">Модификатор</td>
        <?php foreach ($chemicalElements as $chemicalElement) {

            if (isset($modifier)) {
                $dataSource = $prediction['data']['result'];
            } else {
                $dataSource = $sample['data'][$chemicalElement->id]??null;
            }

            $isMod = false;

            if (isset($modifier)) {
                $value = $dataSource[$chemicalElement->name]['predict']??null;
            } else {
                $value = $dataSource;
            }

            if (isset($value)) {
                if ($value < $allModels[$chemicalElement->id]['min']) {
                    $isMod = true;
                }
            }

            if (isset($allModels[$chemicalElement->id]['min'])) { $inNorm = true; } else { $inNorm = false; }

            ?>

            <td class="text-center modificator-td modificator-td-<?=$chemicalElement->id;?>">
                <? if ($isMod) { ?>
                    <a href="#" class="btn btn-success" id="modifier-button-<?=$step;?>-<?=$chemicalElement->id;?>"
                       onclick='prepareModifierList(
                       <?=$chemicalElement->id;?>,
                       <?=$model['id']??$task_id;?>,
                       <?=$sample_id??json_encode($prediction['data']['result']);?>,
                       <?=$step;?>,
                       <?=$total_mass;?>);
                               return false;'> M </a>
                <? } ?>
            </td>
        <?php } ?>
    </tr>
</tbody>