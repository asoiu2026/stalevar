<?php

use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <?php $form = ActiveForm::begin(); ?>
        <div class="row">
            <div class="col">
                <?= $form->field($model, 'name')->input('string')->label('Название'); ?>
                <?= $form->field($model, 'number_details')->input('number')->label('Число деталей в кусте'); ?>
                <?= $form->field($model, 'weight')->input('number', ['step' => 0.01])->label('Вес'); ?>
                <?= $form->field($model, 'slot_flask')->input('number', ['value' => $model->slot_flask ?? 1])->label('Число кустов в опоке'); ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'materials')->widget(Select2::class, [
                    'options' => [
                        'placeholder' => 'Выберите материалы ...',
                        'multiple' => true,
                        'value' => \backend\models\db\DetailsToMaterials::find()
                            ->select(['material_id'])
                            ->where(['detail_id' => $model->id])
                            ->asArray()
                            ->column()
                    ],
                    'pluginOptions' => [
                        'tags' => true,
                        'tokenSeparators' => [',', ' '],
                        'maximumInputLength' => 10
                    ],
                    'data' => ArrayHelper::map(\backend\models\db\Materials::find()->asArray()->all(), 'id', 'name'),
                ])->label('Материалы') ?>
            </div>

        </div>
        <div class="form-group mt-4">
            <div class="row">
                <div class="col-md-6">
                    <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100']) ?>
                </div>
                <div class="col-md-6">
                    <?= Html::a('Назад', '/details', ['class' => 'btn btn-warning ms-2 w-100']); ?>
                </div>
            </div>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>

