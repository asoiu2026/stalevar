<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">

            <?php $form = ActiveForm::begin(); ?>

            <div class="col">
                <?= $form->field($model, 'name')->input('string')->label('Название'); ?>
            </div>
        </div>
        <div class="form-group mt-4">
            <div class="row">
                <div class="col-md-6">
                    <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100']) ?>
                </div>
                <div class="col-md-6">
                    <?= Html::a('Назад', '/events', ['class' => 'btn btn-warning ms-2 w-100']); ?>
                </div>
            </div>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>

