
<h4>Химический состав модификатора</h4>

<?php if (!$prediction['success']) { ?>

    <p>Целевое значение недостижимо</p>

<?php } else { ?>

<div class="row">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col"><?=$modifier->name;?></th>
                    <?php foreach ($chemicalElements as $chemicalElement) { ?>
                        <?php $class = '';
                        // if (isset($sample[$chemicalElement->id])) { $class = 'bg-secondary'; }
                        ?>
                        <th class="<?= $class; ?>" scope="col"><?= $chemicalElement->name; ?></th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Норма</td>
                    <?php foreach ($chemicalElements as $chemicalElement) { ?>
                        <?php
                        $class = '';
                        ?>
                        <td class="<?= $class; ?>"><?= $material_norm[$chemicalElement->id]['min']; ?>-<?= $material_norm[$chemicalElement->id]['max']; ?></td>
                    <?php } ?>
                </tr>
                <tr>
                    <td>Факт</td>
                    <?php foreach ($chemicalElements as $chemicalElement) { ?>

                        <?php
                            $class = '';
                            if (isset($prediction['data']['result'][$chemicalElement->name]['fact'])) {
                                $class = 'bg-success';
                                if ($prediction['data']['result'][$chemicalElement->name]['fact'] < $material_norm[$chemicalElement->id]['min']) {
                                    $class = 'bg-warning';
                                } else if ($prediction['data']['result'][$chemicalElement->name]['fact'] > $material_norm[$chemicalElement->id]['max']) {
                                    $class = 'bg-danger';
                                }
                            }
                        ?>

                        <td class="<?= $class; ?>">
                            <? if (isset($prediction['data']['result'][$chemicalElement->name])) { ?>
                                <?=($prediction['data']['result'][$chemicalElement->name]['fact']);?>
                            <? } else { ?>
                                -
                            <? } ?>
                        </td>
                    <?php } ?>
                </tr>
                <tr>
                    <td>Прогноз</td>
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
                        </td>
                    <?php } ?>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<p><strong>Необходимая масса модификатора:</strong> <?=round($prediction['data']['modifier_mass'], 4);?> кг</p>

<?php } ?>