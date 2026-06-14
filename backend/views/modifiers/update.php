<?php

use \yii\grid\ActionColumn;

/** @var yii\web\View $this */

$this->title = 'Редактирование модификатора';
?>

<div class="site-index">
    <div class="body-content">
        <div class="row">
            <?= $this->render('_form', [
                'model' => $model,
                'chemicalElements' => $chemicalElements,
                'chemicalElementsToMaterial' => $chemicalElementsToMaterial,
            ]) ?>
        </div>
    </div>
</div>
