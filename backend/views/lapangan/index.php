<?php

use frontend\models\Lapangan;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var frontend\models\LapanganSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Selamat Datang di Lapangan Kami!';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="landing-page">

    <div class="banner" style="background-image: url('path/to/banner.jpg'); padding: 100px 0; text-align: center; color: black;">
    <h1><?= Html::encode($this->title) ?></h1>
        <p>Temukan lapangan terbaik untuk kegiatan olahraga Anda. Kami menyediakan lapangan dengan fasilitas terbaik dan harga yang kompetitif.</p>
        <a href="#lapangan-list" class="btn btn-primary btn-lg">Lihat Lapangan</a>
    </div>

    <!-- Daftar Lapangan -->
    <div class="container" id="lapangan-list" style="padding: 50px 0;">
        <h2 class="text-center">Lapangan Kami</h2>
        <div class="row">
            <?php foreach ($dataProvider->models as $lapangan): ?>
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <!-- Menampilkan gambar lapangan jika ada -->
                        <?php if ($lapangan->gambarUrl): ?>
                            <?= Html::img($lapangan->gambarUrl, [
                                'class' => 'card-img-top',
                                'alt' => $lapangan->nama_lapangan,
                                'style' => 'height: 200px; object-fit: cover;'
                            ]) ?>
                        <?php else: ?>
                            <div style="height: 200px; background: #eee; display: flex; align-items: center; justify-content: center;">
                                <em>Gambar tidak tersedia</em>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($lapangan->nama_lapangan) ?></h5>
                            <p><strong>Keterangan:</strong> <?= Html::encode($lapangan->keterangan) ?></p>
                            <p><strong>Fasilitas:</strong> <?= Html::encode($lapangan->fasilitas) ?></p>
                            <p><strong>Lokasi:</strong> <?= Html::encode($lapangan->lokasi) ?></p>
                            <p><strong>Harga:</strong> Rp<?= number_format($lapangan->harga, 0, ',', '.') ?></p>

                            <div class="d-flex justify-content-between">
                                <?= Html::a('Detail', ['lapangan/view', 'id' => $lapangan->id], ['class' => 'btn btn-info']) ?>
                                <?= Html::a('Edit', ['lapangan/update', 'id' => $lapangan->id], ['class' => 'btn btn-warning']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if (!Yii::$app->user->isGuest): ?>
        <div class="container text-center mb-5">
            <?= Html::a('Tambah Lapangan Baru', ['lapangan/create'], ['class' => 'btn btn-success btn-lg']) ?>
        </div>
    <?php endif; ?>
</div>
