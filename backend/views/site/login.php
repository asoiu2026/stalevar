<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
?>
<div class="site-login">
    <div class="mt-5 offset-lg-3 col-lg-6">
        <h1><!--<img src="/img/logo/logo.svg" alt="" style="margin-top: -8px;">--> Сталевар</h1>

        <p>Введите данные для авторизации:</p>

        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

            <?= $form->field($model, 'password')->passwordInput() ?>

            <?= $form->field($model, 'rememberMe')->checkbox() ?>

            <div class="form-group">
                <?= Html::submitButton('Войти', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
            </div>

        <?php ActiveForm::end(); ?>

        <!--
        <div class="container d-flex align-items-center justify-content-center">

            <img src="/MRSU_black.png" alt="" style="width: 300px;">

        </div>

        <p class="text-center">Сделано в лаборатории <br /> искусственного интеллекта <br /> ФГБОУ ВО "МГУ им. Н.П. Огарева"</p>
        --->

    </div>
</div>
