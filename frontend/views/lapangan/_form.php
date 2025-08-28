<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var frontend\models\lapangan $model */
/** @var yii\widgets\ActiveForm $form */
?>

<style>
    .lapangan-form {
        max-width: 600px; /* Mengatur lebar maksimum form */
        margin: 70px auto; /* Menambahkan jarak atas dan bawah serta memusatkan form */
        padding: 20px; /* Menambahkan padding di dalam form */
        background-color: #f8f9fa; /* Warna latar belakang form */
        border-radius: 8px; /* Membuat sudut form menjadi melengkung */
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Menambahkan bayangan pada form */
    }

    .lapangan-form .form-group {
        margin-bottom: 20px; /* Menambahkan jarak antar elemen form */
    }

    .lapangan-form label {
        font-weight: bold; /* Membuat label menjadi tebal */
        color: #495057; /* Mengatur warna label */
    }

    .lapangan-form input[type="text"],
    .lapangan-form input[type="number"],
    .lapangan-form input[type="file"] {
        border: 1px solid #ced4da; /* Mengatur border input */
        border-radius: 4px; /* Membuat sudut input menjadi melengkung */
        padding: 10px; /* Menambahkan padding di dalam input */
        width: 100%; /* Membuat input lebar 100% dari container */
        box-sizing: border-box; /* Menghindari input keluar dari container */
    }

    .lapangan-form .btn {
        width: 100%; /* Tombol akan mengisi lebar penuh */
        padding: 10px; /* Menambahkan padding pada tombol */
        font-size: 16px; /* Mengatur ukuran font tombol */
    }
</style>

<div class="lapangan-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'] //khusus nyimpen gambar
    ]); ?>

    <?= $form->field($model, 'nama_lapangan')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'lokasi')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'keterangan')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fasilitas')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'harga')->textInput() ?>

    <?= $form->field($model, 'gambar')->fileInput(['maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
