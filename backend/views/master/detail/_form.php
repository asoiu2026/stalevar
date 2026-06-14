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
                <?php

                $task_id = Yii::$app->request->get('task_id');

                $task = \backend\models\db\PlannedTask::find()->where(['id' =>$task_id ])->one();

                $detailsIds = \backend\models\db\DetailsToMaterials::find()
                    ->select('detail_id')
                    ->where(['material_id' =>$task->material_id])
                    ->asArray()
                    ->column();

                ?>
                <?= $form->field($model, 'detail_id')->dropDownList(\yii\helpers\ArrayHelper::map(Details::find()->where(['in', 'id', $detailsIds])->asArray()->all(), 'id','name'))->label('Куст'); ?>
            </div>

            <?php  if($model->isNewRecord){ ?>
            <div class="col">
                <?= $form->field($model, 'number_details')->input('number', ['min' => 1])->label('Количество'); ?>
            </div>
                <? } ?>
        </div>
        <div class="form-group mt-4">
            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success']) ?>
            <?= \yii\helpers\Html::a('Назад', $backLink, ['class' => 'btn btn-warning']); ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
