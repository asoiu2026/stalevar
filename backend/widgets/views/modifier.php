<?php $step = isset($step) ? $step : 0; ?>

<div class="row" >
    <div class="col-8">

        <h5><?=$block_title;?></h5>

        <? if (isset($modifier)) { ?>
            <a href="#" class="btn btn-danger btn-sm w-100 mb-2" onclick='removeModifier(<?=$step;?>); return false;'> Отменить модификатор </a>
            <input type="hidden" name="modifier_parameters[<?=$step;?>][chemical_element_id]" value="<?=$chemical_element_id;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][modifier_id]" value="<?=$modifier['id'];?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][modifier_mass]" value="<?=$modifier_mass;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][material_mass]" value="<?=$total_mass;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][task_id]" value="<?=$task_id;?>" />
            <input type="hidden" name="modifier_parameters[<?=$step;?>][data]" value='<?=json_encode($prediction['data']);?>' />
        <? } else { ?>
            <input type="hidden" name="sample_id" value="<?=$sample_id;?>" />
        <? } ?>

        <div class="body-content">

            <p>
                <strong>Масса сплава:</strong> <?=round($total_mass, 4);?> кг.
            </p>

            <div class="row">
                <div class="table-responsive">
                    <table class="table border border-secondary border-3" id="modifier-table">
                        <thead>
                        <tr>
                            <th scope="col">
                                <? if (isset($modifier)) { ?>
                                    <?=$modifier['name']; ?>
                                <? } else { ?>
                                    <?php echo $sample['id']; ?>
                                <? } ?>
                            </th>
                            <?php foreach ($chemicalElements as $chemicalElement) { ?>
                                <th scope="col"><?= $chemicalElement->name; ?></th>
                            <?php } ?>
                        </tr>
                        </thead>
                        <tbody id="modifier-calculator-step-<?=$step;?>">
                        <tr>
                            <td>Норма</td>
                            <?php foreach ($chemicalElements as $chemicalElement) { ?>
                                <td><?= $allModels[$chemicalElement->id]['min']; ?>-<?= $allModels[$chemicalElement->id]['max']; ?></td>
                            <?php } ?>
                        </tr>

                            <tr>
                                <td>Факт</td>
                                <?php foreach ($chemicalElements as $chemicalElement) {
                                    if (isset($allModels[$chemicalElement->id]['min'])) { $inNorm = true; } else { $inNorm = false; }
                                    $class = '';
                                    if (isset($sample['data'][$chemicalElement->id]) && $inNorm) {
                                        $class = 'bg-success';
                                        if ($sample['data'][$chemicalElement->id] < $allModels[$chemicalElement->id]['min']) {
                                            $class = 'bg-warning';
                                        } else if ($sample['data'][$chemicalElement->id] > $allModels[$chemicalElement->id]['max']) {
                                            $class = 'bg-danger';
                                        }
                                    }
                                    ?>
                                    <td class="<?= $class; ?>">
                                        <? if (1) {//$inNorm) { ?>
                                            <?=
                                                isset($sample['data'][$chemicalElement->id]) ?
                                                (number_format($sample['data'][$chemicalElement->id], 4, '.', '')) :
                                                '-';
                                            ?>
                                        <? } else { ?>
                                            <?='-';?>
                                        <? } ?>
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
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <? if (isset($sample_id) or isset($prediction['data']['result'])) { ?>
            <h5>Модификаторы</h5>

            <div id="modifiers-selector-widgets" class="row d-flex">

            </div>
        <? } ?>
    </div>
    <hr/>
</div>

<button type="submit" id="modifier_submit" class="btn btn-primary">Применить модификаторы</button>