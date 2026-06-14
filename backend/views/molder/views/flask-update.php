<?php

use \yii\grid\ActionColumn;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

use backend\models\db\Events;

/** @var yii\web\View $this */

$this->title = 'Редактирование опоки';
?>

<div class="site-index">
    <div class="body-content">
        <div class="row">
            <?php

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
                            <div class="col-md-3">
                                <?= $form->field($model, 'name')
                                    ->input('string', [
                                        'disabled' => $disabled,
                                    ])
                                    ->label('Название'); ?>
                            </div>
                            <div class="col-md-3">
                                <?= $form->field($model, 'status')->dropDownList(\backend\models\db\Flasks::getStatusesList()
                                )->label('Статус'); ?>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <?= Html::submitButton(('Сохранить'), ['class' => 'btn btn-success']) ?>
                            <?= \yii\helpers\Html::a('Назад', $backLink, ['class' => 'btn btn-warning']); ?>

                        </div>
                    </div>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
