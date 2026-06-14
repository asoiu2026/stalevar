<?php

use kartik\date\DatePicker;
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
            <?php $form = ActiveForm::begin(); ?>
            <div class="col">
                <?= $form->field($model, 'date')->widget(DatePicker::class,
                    [
                        'value' => Yii::$app->request->get('date', null) ?? date('Y-m-d'),
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            'autoclose' => true,
                            'todayBtn' => true,
                            'todayHighlight' => true,
                        ]
                    ])->label('Дата'); ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'complex_id')->dropDownList(ArrayHelper::map(Complexes::find()->asArray()->all(), 'id', 'name'))->label('Комлекс'); ?>
            </div>
            <div class="col">
                <?= $form->field($model, 'material_id')->dropDownList(ArrayHelper::map(Materials::find()->asArray()->all(), 'id', 'name'))->label('Материал'); ?>
            </div>

            <div class="col">
                <label class="form-label" for=""> Кусты деталей </label>
                <div class="input-group mb-2">
                    <?= Html::dropDownList(
                        'details',
                        null,
                        ArrayHelper::map(\backend\models\db\Details::find()->asArray()->all(), 'id', 'name'),
                        [
                            'class' => 'form-select',
                            'id' => 'detail-selector'
                        ]
                    ); ?>
                    <a href="#" class="btn btn-success" onclick="addDetail(this); return false;">Добавить</a>
                </div>

                <ul class="list-group mb-2" id="detail-list">
                    <?php

                    if(in_array($model->status, [
                        \backend\models\db\PlannedTask::CREATED,
                        \backend\models\db\PlannedTask::SENT_FOR_MOLDING,
                    ])){
                        if (isset($details)) {
                            foreach ($details as $detail) {
                                echo \Yii::$app->view->render('detail-widget', ['detail' => ['id' => $detail->detail->id, 'name' => $detail->detail->name]]);
                            }
                            //\Yii::$app->view->render('detail-widget', ['detail' => ['id' => 11, 'name' => 'ddd']]);
                        }
                    }
                    //\Yii::$app->view->render('detail-widget', ['detail' => ['id' => 11, 'name' => 'ddd']]);
                    // todo render of exist
                    ?>

                </ul>

                <script>

                    function addDetail(_obj) {

                        $.ajax({
                            method: "POST",
                            dataType: 'html',
                            url: "/master/detail-widget",
                            data: {
                                id: $(_obj).parent().find('#detail-selector').val()
                            }
                        }).done(function (data) {
                            $("#detail-list").append(data);
                        });

                    }

                    function removeDetail(_obj, id) {
                        $(_obj).closest('li').remove();
                    }

                </script>

            </div>


        </div>
        <div class="form-group mt-4">
            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success']) ?>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>

