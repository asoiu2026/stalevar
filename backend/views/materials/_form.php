<?php

use backend\models\db\ModifierMaterial;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use backend\models\db\Modifiers;

?>

<?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-12">
            <div class="body-content">
                <div class="row">
                    <div class="col">
                        <?= $form->field($model, 'name')->input('string')->label('Название'); ?>
                    </div>
                    <div class="col">
                        <?= $form->field($model, 'percentage_of_carbon_monoxide')->input('number', ['step' => 0.01, 'min' => 0.01, 'max' => 100])->label('% Угара'); ?>
                    </div>
                    <div class="col">
                        <?= $form->field($model, 'modifiers')->widget(Select2::class, [
                            'options' => [
                                'placeholder' => 'Выберите модификаторы ...',
                                'multiple' => true,
                                'value' => ModifierMaterial::find()
                                    ->select(['modifier_id'])
                                    ->where(['material_id' => $model->id])
                                    ->asArray()
                                    ->column()
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                                'tokenSeparators' => [',', ' '],
                                'maximumInputLength' => 10
                            ],
                            'data' => ArrayHelper::map(Modifiers::find()->asArray()->all(), 'id', 'name'),
                        ])
                            ->label('Модификаторы') ?>
                    </div>
                    <div class="col">
                        <?= $form->field($model, 'details')->widget(Select2::class, [
                            'options' => [
                                'placeholder' => 'Выберите материалы ...',
                                'multiple' => true,
                                'value' => \backend\models\db\DetailsToMaterials::find()
                                    ->select(['detail_id'])
                                    ->where(['material_id' => $model->id])
                                    ->asArray()
                                    ->column()
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                                'tokenSeparators' => [',', ' '],
                                'maximumInputLength' => 10
                            ],
                            'data' => ArrayHelper::map(\backend\models\db\Details::find()->asArray()->all(), 'id', 'name'),
                        ])
                            ->label('Детали') ?>
                    </div>
                </div>


                <hr/>

                <div class="row row-cols-4 row-cols-lg-4 g-2 g-lg-3">
                    <?php foreach ($chemicalElements as $element) { ?>
                        <div class="col">

                            <label class="form-label"><?= $element->name; ?></label>
                            <div class="input-group">
                                <div class="form-floating">
                                    <?= Html::input('number', 'min[' . $element->id . ']',
                                        $chemicalElementsToMaterial[$element->id]['min'] ?? '',
                                        ['placeholder' => 'Минимум', 'class' => 'form-control', 'step' => 0.001, 'min' => 0, 'max' => 100]); ?>
                                    <label>Минимум</label>
                                </div>
                                <div class="form-floating">
                                    <?= Html::input('number', 'max[' . $element->id . ']',
                                        $chemicalElementsToMaterial[$element->id]['max'] ?? '',
                                        ['placeholder' => 'Максимум', 'class' => 'form-control', 'step' => 0.001, 'min' => 0, 'max' => 100]); ?>
                                    <label>Максимум</label>
                                </div>
                            </div>
                        </div>
                    <? } ?>
                </div>

                <div class="form-group mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= Html::a('Назад', '/materials', ['class' => 'btn btn-warning ms-2 w-100']); ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>