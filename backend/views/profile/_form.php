<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Редактирование профиля';

?>

<?php $form = ActiveForm::begin([
    'enableAjaxValidation' => true,
    'id' => 'user-form',
    'options' => [
        'class' => 'form-horizontal',
        'autocomplete' =>"off",
        'enctype' => 'multipart/form-data'
    ]
]); ?>

    <div class="row">
        <div class="col-12">
            <div class="body-content">
                <div class="row">
                    <div class="col">

                        <?= $form->field($model, 'username')->hiddenInput()->label(false); ?>

                        <?= $form->field($model, 'email')->hiddenInput()->label(false); ?>

                        <p><strong>Пользователь:</strong><?=$model->username;?></p>

                        <p><strong>E-mail:</strong> <?=$model->email;?></p>

                        <div style="max-width: 200px;">
                            <?= $form->field($model, 'image_upload')->fileInput([
                                'accept' => 'image/jpeg',
                                'class' => 'filepond',
                            ]); ?>
                        </div>

                        <?php if ($model->image) { ?>
                            <div id="image_upload_preview" data-preview="/uploads/images/<?=$model->image;?>"></div>
                        <?php } ?>

                        <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100 mt-2']) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php ActiveForm::end(); ?>