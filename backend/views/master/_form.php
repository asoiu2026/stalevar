<?php

use common\models\User;
use kartik\date\DatePicker;
use kartik\datetime\DateTimePicker;
use kartik\select2\Select2;
use yii\db\Query;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

use backend\models\db\Complexes;
use backend\models\db\Materials;

?>

<div class="site-index">
    <h4><?= $this->title; ?></h4>
    <div class="body-content">
        <div class="row">

            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'danger' : $type ?> alert-dismissible fade show"
                     role="alert">
                    <?= $message ?>
                </div>
            <?php endforeach; ?>

            <?php


            // deprecated
            /*
            if ($model->errors) { ?>
                <? foreach ($model->errors as $error) { ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong><?php echo $error[0] ?? ''; ?></strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php } ?>
            <?php } */ ?>

            <?php
                $form = ActiveForm::begin();
                $model->date = $model->isNewRecord ? date('Y-m-d') : $model->date;
            ?>
            <div class="col">
                <?/* $form->field($model, 'date')->widget(DatePicker::class,
                    [

                        //'value' => $model->isNewRecord ? date('Y-m-d') : $model->date,
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            //'todayHighlight' => true,
                            'autoclose' => true,
                            'todayBtn' => true,
                            //'startDate' =>  Yii::$app->user->can('admin') ? null : date('Y-m-d'),
                        ],
                    ])->label('Дата'); **/?>
            </div>
            <div class="col">
                <?= $form->field($model, 'date')->widget(DateTimePicker::classname(), [
                    'options' => ['placeholder' => 'Enter event time ...'],
                    'pluginOptions' => [
                        'autoclose' => true,
                        'format' => 'yyyy-mm-dd hh:ii:ss'
                    ]
                ])->label('Дата'); ?>
            </div>


            <div class="col">
                <?= $form->field($model, 'complex_id')->dropDownList(ArrayHelper::map(Complexes::find()->asArray()->all(), 'id', 'name'))->label('Комплекс'); ?>
            </div>
            <div class="col">
                <?php

                $disabled = false;
                if (!$model->isNewRecord) {
                    if (\backend\models\db\PlannedTaskDetail::find()->where(['task_id' => $model->id])->count() != 0) {
                        $disabled = true;
                    }
                }

                ?>
                <?= $form->field($model, 'material_id')->dropDownList(ArrayHelper::map(Materials::find()->asArray()->all(), 'id', 'name'), ['disabled' => $disabled])->label('Материал'); ?>
            </div>
            <div class="col">
                <?php

                $role = 'filler';

                $userIds = (new Query())
                    ->select('user_id')
                    ->from('auth_assignment')
                    ->where(['item_name' => $role])
                    ->column();
                ?>

                <?php
                    $userQuery = User::find()->where(['id' => $userIds]);

                    $disabled = [];
                    $userQuery->andWhere(['status' => 9]);
                    $query = $userQuery->all();

                    foreach ($query as $user) {
                        $disabled[$user->id] = ['disabled' => true];
                    }

                ?>

                <?= $form->field($model, 'fillers')->widget(Select2::class, [
                    'options' => [
                        'placeholder' => 'Выберите заливщиков ...',
                        'multiple' => true,
                        'value' => \backend\models\db\PlannedTasksUsers::find()
                            ->select(['user_id'])
                            ->where(['task_id' => $model->id])
                            ->asArray()
                            ->column(),
                        'options' => $disabled,
                    ],
                    'pluginOptions' => [
                        'tags' => true,
                        'tokenSeparators' => [',', ' '],
                        'maximumSelectionLength' => 2,
                    ],
                    'data' => ArrayHelper::map(
                        User::find()->where(['id' => $userIds])->asArray()->all(), 'id', 'username'
                    ),
                ])
                    ->label('Заливщики') ?>
            </div>
            <div class="col">
                <?php

                if(Yii::$app->user->can('admin') and !$model->isNewRecord){


                    if($model->stoves_id != null){
                        echo $form->field($model, 'task_number')->textInput(['type' => 'number'])->label('Номер плавки');
                    }

                }
                ?>

            </div>

            <div class="form-group">

                <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
                <?= \yii\helpers\Html::a('Назад', $backLink, ['class' => 'btn btn-warning']); ?>

            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>

<style>
    [aria-disabled="true"] {
        display: none;
    }
</style>
