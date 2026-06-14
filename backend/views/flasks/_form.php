<?php

use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

use backend\models\db\Events;

$disabled = false;
if (Yii::$app->authManager->checkAccess(Yii::$app->user->identity->id, 'molder')) {
    $disabled = true;
}

?>

<?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-12">
            <div class="body-content">
                <div class="row">
                    <div class="col-md-4">
                        <?= $form->field($model, 'name')
                            ->input('string', [
                                'disabled' => $disabled,
                            ])
                            ->label('Название'); ?>
                    </div>
                    <div class="col-md-4">
                        <?= $form->field($model, 'status')->dropDownList(\backend\models\db\Flasks::getStatusesList()
                        )->label('Статус'); ?>
                    </div>
                </div>
                <div class="form-group mt-4">
                    <div class="row">
                        <div class="col-md-6">
                            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success w-100']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= Html::a('Назад', '/flasks', ['class' => 'btn btn-warning ms-2 w-100']); ?>
                        </div>
                    </div>                </div>
            </div>
        </div>
    </div>
<?php ActiveForm::end(); ?>