<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use \backend\models\db\Details;

?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">
            <?php $form = ActiveForm::begin(); ?>
            <div class="col">
                <?= $form->field($model, 'detail_id')
                    ->dropDownList(\yii\helpers\ArrayHelper::map(Details::find()->asArray()->all(), 'id','name'), ['disabled' => true])
                    ->label('Куст');
                ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'flask_id')->dropDownList(\yii\helpers\ArrayHelper::map(\backend\models\db\Flasks::find()->orderBy(['id' => SORT_ASC])->asArray()->all(), 'id','name'))
                    ->label('Опока') ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'number_bush')->input('text')
                    ->label('Номер куста') ?>
            </div>
            <div class="form-group mt-4">
                <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success']) ?>
                <?= \yii\helpers\Html::a('Назад', $backLink, ['class' => 'btn btn-warning']); ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
