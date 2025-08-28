<?php

use yii\helpers\Url;

/** @var $booking app\models\Booking */

$this->registerCssFile("@web/css/booking-success.css"); // load css
$this->registerJsFile("@web/js/booking-success.js", ['depends' => [\yii\web\JqueryAsset::class]]);
?>

<main class="container d-flex justify-content-center align-items-center">
    <div class="card success-card shadow border-0 rounded-4 p-4 w-100">
        <div class="text-center">
            <div class="mb-3">
                <span class="display-4 text-success">🎉</span>
            </div>
            <h2 class="fw-bold text-success mb-3">Pembayaran Berhasil!</h2>
            <p class="text-muted">Booking Anda sudah terkonfirmasi.</p>
        </div>
        <hr>
        <ul class="list-unstyled mb-4">
            <li><strong>Lapangan:</strong> <?= $booking->nama_lapangan ?></li>
            <li><strong>Tanggal:</strong> <?= $booking->tanggal ?></li>
            <li><strong>Jam:</strong> <?= $booking->jam ?></li>
            <li><strong>Total:</strong> Rp <?= number_format($booking->total_harga, 0, ',', '.') ?></li>
        </ul>
        <div class="text-center">
            <a href="<?= Url::to(['booking/index', 'id' => $booking->lapangan_id, 'date' => $booking->tanggal]) ?>"
               class="btn btn-success px-4 py-2 rounded-pill shadow-sm">
                Booking Lagi
            </a>
        </div>
    </div>
</main>
