<?php


use kartik\select2\Select2;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

use backend\models\db\ModifierMaterial;
use backend\models\db\Materials;

?>

<?php $form = ActiveForm::begin(); ?>

    <h4><?=$this->title;?></h4>
    <div class="row">
        <div class="col-12">
            <div class="body-content">
                <div class="row">
                    <div class="col-4">
                        <?= $form->field($model, 'name')->input('string')->label('Название'); ?>

                        <?= $form->field($model, 'materials')->widget(Select2::class, [
                            'options' => [
                                'placeholder' => 'Выберите материалы ...',
                                'multiple' => true,
                                'value' => ModifierMaterial::find()
                                    ->select(['material_id'])
                                    ->where(['modifier_id' => $model->id])
                                    ->asArray()
                                    ->column()
                            ],
                            'pluginOptions' => [
                                'tags' => true,
                                'tokenSeparators' => [',', ' '],
                                'maximumInputLength' => 10
                            ],
                            'data' => ArrayHelper::map(Materials::find()->asArray()->all(), 'id', 'name'),

                        ])->label('Материалы') ?>
                    </div>


                    <div class="col-8">

                        <label class="form-label" for="modifiers-materials">Состав</label>

                        <div class="row row-cols-2 row-cols-lg-2 g-2 g-lg-3">
                            <?php foreach ($chemicalElements as $element) { ?>
                                <div class="col">

                                    <label  class="form-label"><?= $element->name; ?></label>
                                    <div class="input-group">
                                        <div class="form-floating">
                                            <?= Html::input('number', 'min[' . $element->id . ']',
                                                $chemicalElementsToMaterial[$element->id]['min'] ?? '',
                                                ['placeholder' => 'Минимум', 'class' => 'form-control', 'step' => 0.01, 'min' => 0, 'max' => 100]); ?>
                                            <label>Минимум</label>
                                        </div>
                                        <div class="form-floating">
                                            <?= Html::input('number', 'max[' . $element->id . ']',
                                                $chemicalElementsToMaterial[$element->id]['max'] ?? '',
                                                ['placeholder' => 'Максимум', 'class' => 'form-control', 'step' => 0.01, 'min' => 0, 'max' => 100]); ?>
                                            <label>Максимум</label>
                                        </div>

                                        <div class="form-floating">
                                            <?= Html::input('number', 'loss[' . $element->id . ']',
                                                $chemicalElementsToMaterial[$element->id]['loss'] ?? '',
                                                ['placeholder' => '% угара', 'class' => 'form-control', 'step' => 0.01, 'min' => 0, 'max' => 100]); ?>
                                            <label>% угара</label>
                                        </div>

                                    </div>
                                </div>
                            <? } ?>
                        </div>
                    </div>

                </div>

                <hr/>

                <div class="form-group mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= Html::a('Назад', '/modifiers', ['class' => 'btn btn-warning ms-2 w-100']); ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
<?php ActiveForm::end(); ?>