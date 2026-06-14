<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use common\models\User;

$this->title = $title;

$form = ActiveForm::begin([
    'enableAjaxValidation' => true,
    'id' => 'user-form',
    'options' => ['class' => 'form-horizontal', 'autocomplete' =>"off"],
]);

?>

<h1><?=$title?></h1>

<?= $form->field($model, 'id')->hiddenInput()->label(false); ?>
<?= $form->field($model, 'username'); ?>
<?= $form->field($model, 'email'); ?>
<?= $form->field($model, 'password')->passwordInput(["autocomplete"=>"new-password"]) ?>
<?= $form->field($model, 'role')->radioList( User::getSystemRoles() ); ?>

<?= Html::submitButton('Сохранить', ['class' => 'btn btn-primary w-100 mt-2']) ?>

<?php ActiveForm::end() ?>
