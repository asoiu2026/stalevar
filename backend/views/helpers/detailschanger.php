<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;

$this->title = 'Обмен опок между задачами';
?>

<h1><?= Html::encode($this->title) ?></h1>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success">
        <?= Yii::$app->session->getFlash('success') ?>
    </div>
<?php elseif (Yii::$app->session->hasFlash('error')): ?>
    <div class="alert alert-danger">
        <?= Yii::$app->session->getFlash('error') ?>
    </div>
<?php endif; ?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'task1_id')->widget(Select2::class, [
    'data' => $taskList,
    'options' => ['placeholder' => 'Выберите первую задачу...'],
    'pluginOptions' => [
        'allowClear' => true,
    ],
]) ?>

<?= $form->field($model, 'task2_id')->widget(Select2::class, [
    'data' => $taskList,
    'options' => ['placeholder' => 'Выберите вторую задачу...'],
    'pluginOptions' => [
        'allowClear' => true,
    ],
]) ?>

<hr/>

<div class="form-group">
    <?= Html::submitButton('Обменять опоки', ['class' => 'btn btn-primary w-100']) ?>
</div>

<?php ActiveForm::end(); ?>
