<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
$this->title = 'Detail Pemesanan';
$this->registerCssFile('@web/css/konfirmasi.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::className()]]);

// Tangkap parameter dari URL
$namaLapangan = Yii::$app->request->get('namaLapangan');
$lokasi = Yii::$app->request->get('lokasi');
$rating = Yii::$app->request->get('rating');
$tanggal = Yii::$app->request->get('date');
$jam = Yii::$app->request->get('time');
$biayaSewa = Yii::$app->request->get('biayaSewa');
$biayaTambahan = 0; // Bisa diisi dari sumber lain jika ada biaya tambahan

// Pastikan data bookingDetails diatur dengan benar
$bookingDetails = [
    'namaLapangan' => $namaLapangan,
    'lokasi' => $lokasi,
    'rating' => $rating,
    'tanggal' => $tanggal,
    'jam' => $jam,
    'biayaSewa' => $biayaSewa,
    'biayaTambahan' => $biayaTambahan
];
?>
<div class="container mt-5 p-5">
    <div class="row">
        <!-- Bagian Kiri: Informasi Lapangan -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title"><?= Html::encode($bookingDetails['namaLapangan']) ?></h4>
                    <p class="card-text">
                        <strong>Lokasi:</strong> <?= Html::encode($bookingDetails['lokasi']) ?><br>
                        <strong>Rating:</strong> <?= Html::encode($bookingDetails['rating']) ?>
                    </p>
                    <hr>
                    <h5>Lapangan Utama Futsal</h5>
                    <p><?= Html::encode($bookingDetails['tanggal']) ?></p>
                    <p><?= Html::encode($bookingDetails['jam']) ?></p>
                    <p><strong>Rp<?= isset($bookingDetails['biayaSewa']) ? number_format($bookingDetails['biayaSewa'], 0, ',', '.') : '0' ?></strong></p>
                </div>
            </div>
            <a href="<?= Url::to(['booking/index']) ?>">Kembali</a>
        </div>

        <!-- Bagian Kanan: Ringkasan Biaya -->
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Rincian Biaya</h5>
                    <p>Biaya Sewa: Rp<?= isset($bookingDetails['biayaSewa']) ? number_format($bookingDetails['biayaSewa'], 0, ',', '.') : '0' ?></p>
                    <p>Biaya Produk Tambahan: Rp<?= isset($bookingDetails['biayaTambahan']) ? number_format($bookingDetails['biayaTambahan'], 0, ',', '.') : '0' ?></p>
                    <hr>
                    <p><strong>Total Bayar: Rp<?= number_format(($bookingDetails['biayaSewa'] ?? 0) + ($bookingDetails['biayaTambahan'] ?? 0), 0, ',', '.') ?></strong></p>
                </div>
            </div>
            <!-- Bagian Pembayaran -->
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Atur Pembayaran</h5>
                    <p>Bayar Lunas: Rp<?= isset($bookingDetails['biayaSewa']) ? number_format($bookingDetails['biayaSewa'], 0, ',', '.') : '0' ?></p>
                </div>
                <div class="form-group">
                        <?= Html::a('Lanjutkan ke Pembayaran', ['booking/pembayaran', 'date' => $tanggal, 'time' => $jam]) ?>
                </div>
            </div>
        </div>
