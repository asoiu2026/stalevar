<?php

use app\models\lk\category\TeaserCategory;

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TeaserCategoryBonusEcpmSearch $model */
/** @var yii\widgets\ActiveForm $form */

?>
<div class="limit-search">
    <div class="row mt-2">
        <div class="col-md-12">
            <?php $form = ActiveForm::begin([
                'action' => [Yii::$app->controller->action->id],
                'method' => 'get',
                'options' => ['class' => 'filter-form d-flex justify-content-between align-items-center'],
            ]); ?>
            <div class="filter-form-item">
                <?= $form->field($model, 'teaser_category_id')->dropDownList(TeaserCategory::getActiveList(), ['prompt' => Yii::t('lk', 'Category')]) ?>
            </div>
            <div class="filter-form-item">
                <div class="form-group">
                    <?= Html::submitButton(Yii::t('lk', 'Apply'), ['class' => 'btn btn-black']) ?>
                    <?= Html::a(Yii::t('lk', 'Reset'), [Yii::$app->controller->action->id], ['class' => 'btn btn-accent']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
