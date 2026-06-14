<?php

use backend\models\db\Complexes;
use backend\models\db\Details;
use backend\models\db\Materials;
use backend\models\db\Stoves;
use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use \common\models\User;

?>


<?php $form = ActiveForm::begin(['action' => [$this->context->action->id], 'method' => 'get', 'options' => ['class' => 'filter-form']]); ?>
<div class="row">
    <div class="col-sm-6">
        <?= $form->field($model, 'date_start')->widget(DatePicker::class,
            [
                'value' => Yii::$app->request->get('date_start', null) ?? date('Y-m-d'),
                'pluginOptions' => [
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true,
                    'autoclose' => true,

                ]
            ])->label('Дата начала'); ?>
    </div>
    <div class="col-sm-6">
        <?= $form->field($model, 'date_end')->widget(DatePicker::class,
            [
                'value' => Yii::$app->request->get('date_end', null) ?? date('Y-m-d'),
                'pluginOptions' => [
                    'format' => 'yyyy-mm-dd',
                    'todayBtn' => true,
                    'todayHighlight' => true,
                    'autoclose' => true,

                ]
            ])->label('Дата конца'); ?>
    </div>
</div>
<div class="row">
    <div class="col-sm-3">
        <?= $form->field($model, 'stoves_id_')->dropDownList(ArrayHelper::map(Stoves::find()->asArray()->all(), 'id', 'name'), ['prompt' => 'Не выбрано'])->label('Печь'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'master_id_')->dropDownList(User::getUsers(User::ROLE_MASTER), ['prompt' => 'Не выбрано'])->label('Мастер'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'molder_id_')->dropDownList(User::getUsers(User::ROLE_MOLDER), ['prompt' => 'Не выбрано'])->label('Формовщик'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'lab_id_')->dropDownList(User::getUsers(User::ROLE_LAB_CONTROLLER), ['prompt' => 'Не выбрано'])->label('Лаборант-контроллер'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'smelter_id_')->dropDownList(User::getUsers(User::ROLE_SMELTER), ['prompt' => 'Не выбрано'])->label('Плавильщик'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'filler_id_')->dropDownList(User::getUsers(User::ROLE_FILLER), ['prompt' => 'Не выбрано'])->label('Заливщик'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'material_id_')->dropDownList(ArrayHelper::map(Materials::find()->asArray()->all(), 'id', 'name'), ['prompt' => 'Не выбрано'])->label('Материал'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'number_bush_')->textInput()->label('Номер куста'); ?>
    </div>
    <div class="col-sm-3">
        <?= $form->field($model, 'task_number_')->textInput()->label('Номер плавки'); ?>
    </div>
</div>
<div class="row">
    <div class="col-sm-3">
        <?= Html::submitButton(('Применить'), ['class' => 'btn btn-success']) ?>
        <?= Html::a('Export', '/reports/export', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>



