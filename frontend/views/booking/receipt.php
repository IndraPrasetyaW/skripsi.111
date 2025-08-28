<?php

use yii\helpers\Html;

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Booking</title>
    <style>
        /* Tambahkan gaya CSS jika diperlukan */
        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
        }

        .details {
            margin: 20px;
        }
    </style>
</head>
<body>
<h1>Bukti Booking Lapangan</h1>
<div class="details">
    <p>Nama Lapangan: <?= Html::encode($booking->nama_lapangan) ?></p>
    <p>Tanggal: <?= Html::encode($booking->tanggal) ?></p>
    <p>Jam: <?= Html::encode($booking->jam) ?></p>
    <p>Status: <?= Html::encode($booking->status) ?></p>
    <p>Start Time: <?= Html::encode($booking->start_time) ?></p>
    <!-- Tambahkan detail lain sesuai kebutuhan -->
</div>
</body>
</html>
