<?php

use backend\models\db\ChemicalElements;
use backend\models\db\ChemicalElementsToMaterial;
use yii\data\ArrayDataProvider;
use \yii\grid\ActionColumn;

/** @var yii\web\View $this */

$this->title = 'Карта плавки';

// временно



//return new ArrayDataProvider(['allModels' => $allModels, 'sort' => false, 'pagination' => false]);



?>


<div class="site-index">
    <h4>Химический состав плавки</h4>
    <div class="body-content">
        <div class="row">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th scope="col">Плавка номер № ... </th>
                        <?php foreach ($chemicalElements as $chemicalElement) { ?>
                            <th scope="col"><?= $chemicalElement->name;?></th>
                        <? } ?>
                    </tr>
                    </thead>
                    <tbody>

                    <tr>
                        <td>Норма</td>
                        <?php foreach ($chemicalElements as $chemicalElement) { ?>
                            <td><?= $allModels[$chemicalElement->id]['min'];?>-<?= $allModels[$chemicalElement->id]['max'];?></td>
                        <? } ?>
                    </tr>
                    </tbody>
                </table>
            </div>



        </div>
    </div>

</div>