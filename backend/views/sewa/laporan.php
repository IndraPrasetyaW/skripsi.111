<?php
use yii\helpers\Html;

/** @var string $tanggal */
/** @var array $bookings */
/** @var int $totalHarga */

?>

<h2>Laporan Penyewaan Tanggal <?= Html::encode($tanggal) ?></h2>

<table class="table table-bordered" style="width:100%; border-collapse: collapse;" border="1">
    <thead>
    <tr>
        <th>No</th>
        <th>Nama Penyewa</th>
        <th>Nama Lapangan</th>
        <th>Tanggal</th>
        <th>Jam</th>
        <th>Status</th>
    </tr>
    </thead>
    <tbody>
    <?php $no = 1; foreach ($bookings as $booking): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= Html::encode($booking->user->username ?? '-') ?></td>
            <td><?= Html::encode($booking->lapangan->nama_lapangan ?? '-') ?></td>
            <td><?= Html::encode($booking->tanggal) ?></td>
            <td><?= Html::encode($booking->jam) ?></td>
            <td><?= Html::encode($booking->status) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h3 style="text-align: right; margin-top: 20px;">
    Total Harga: <strong>Rp<?= number_format($totalHarga, 0, ',', '.') ?></strong>
</h3>
