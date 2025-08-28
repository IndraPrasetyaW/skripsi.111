<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Admin Signup';
?>
<div class="site-signup" style="max-width: 400px; margin: 50px auto;">
    <h2><?= Html::encode($this->title) ?></h2>
    <p>Silakan isi form untuk mendaftar sebagai admin:</p>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>
    <?= $form->field($model, 'email') ?>
    <?= $form->field($model, 'password')->passwordInput() ?>

    <div class="form-group mt-3">
        <?= Html::submitButton('Daftar', ['class' => 'btn btn-primary w-100']) ?>
    </div>

    <div class="mt-2 text-center">
        <?= Html::a('Sudah punya akun? Login di sini', ['site/login']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
