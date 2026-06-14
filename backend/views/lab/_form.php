<?php

use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use \backend\models\db\Stoves;

?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">
            <?php $form = ActiveForm::begin(); ?>

            <div class="col">
                <?= $form->field($model, 'loading_fact')->textInput(['type' => 'number'])->label('Фактический вес кг.'); ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'temperature')->textInput(['type' => 'number'])->label('Температура слива'); ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'stoves_id')->dropDownList(ArrayHelper::map(Stoves::find()->asArray()->all(), 'id', 'name'))->label('№ печи'); ?>
            </div>
        </div>
        <div class="form-group mt-4">
            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success']) ?>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>

