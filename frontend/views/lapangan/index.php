<?php
use frontend\models\Lapangan;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Selamat Datang di Lapangan Kami!';
$this->params['breadcrumbs'][] = $this->title;
?>

<!-- Google Font Modern -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f7f8fc;
        color: #333;
        margin: 0;
        padding: 0;
    }

    .banner {
        background-image: url('path/to/banner.jpg');
        background-size: cover;
        background-position: center;
        padding: 120px 20px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .banner::after {
        content: "";
        position: absolute;
        top:0; left:0; right:0; bottom:0;
        background: rgba(0,0,0,0.5);
    }

    .banner h1, .banner p, .banner a {
        position: relative;
        z-index: 2;
    }

    .banner h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        animation: fadeInUp 1s ease forwards;
    }

    .banner p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        animation: fadeInUp 1.2s ease forwards;
    }

    .banner .btn {
        animation: fadeInUp 1.5s ease forwards;
    }

    .container h2 {
        font-weight: 700;
        margin-bottom: 40px;
        text-align: center;
        animation: fadeInUp 1s ease forwards;
    }

    /* Poster-style Card */
    .lapangan-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        transition: transform 0.3s ease;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .lapangan-card:hover {
        transform: translateY(-8px) scale(1.02);
    }

    .lapangan-card img {
        width: 100%;
        height: 400px;
        object-fit: cover;
        display: block;
    }

    .lapangan-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        top: 0;
        background: linear-gradient(to top, rgba(255,255,255,0.9) 30%, rgba(255,255,255,0) 90%);
        color: #000;
        opacity: 0;
        transition: opacity 0.3s ease;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }


    .lapangan-card:hover .lapangan-overlay {
        opacity: 1;
    }

    .lapangan-overlay h5 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .lapangan-overlay p {
        font-size: 0.95rem;
        margin: 0 0 8px 0;
    }

    .lapangan-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 12px;
    }

    /* Tombol Outline Style */
    .btn-outline-custom {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1.5px solid #000;
        background: transparent;
        color: #000;
        border-radius: 30px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-outline-custom:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .btn-solid-custom {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.85rem;
        background: #000;
        color: #fff;
        border: none;
        border-radius: 30px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-solid-custom:hover {
        background: #222;
    }

    /* Responsive grid */
    .row.g-4 {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .col-md-4, .col-sm-6 {
        flex: 1 1 calc(25% - 20px); /* 4 kolom */
    }

    @media (max-width: 992px) {
        .col-md-4, .col-sm-6 {
            flex: 1 1 calc(50% - 20px);
        }

        .lapangan-card img {
            height: 300px;
        }
    }

    @media (max-width: 576px) {
        .col-md-4, .col-sm-6 {
            flex: 1 1 100%;
        }

        .lapangan-card img {
            height: 250px;
        }
    }

    @keyframes fadeInUp {
        0% { opacity:0; transform: translateY(20px); }
        100% { opacity:1; transform: translateY(0); }
    }

    .scroll-card {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }

    .scroll-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div class="landing-page">

    <!-- Banner -->
    <div class="banner">
        <h1><?= Html::encode($this->title) ?></h1>
        <p>Temukan lapangan terbaik untuk kegiatan olahraga Anda. Kami menyediakan lapangan dengan fasilitas terbaik dan harga yang kompetitif.</p>
        <a href="#lapangan-list" class="btn btn-primary btn-lg">Lihat Lapangan</a>
    </div>

    <!-- Daftar Lapangan -->
    <div class="container" id="lapangan-list" style="padding: 50px 0;">
        <h2>Lapangan Kami</h2>
        <div class="row g-4">
            <?php foreach ($dataProvider->models as $index => $lapangan): ?>
                <div class="col-md-4 col-sm-6 scroll-card" style="transition-delay: <?= $index * 0.15 ?>s;">
                    <div class="lapangan-card">
                        <?php if ($lapangan->gambarUrl): ?>
                            <?= Html::img($lapangan->gambarUrl, [
                                'alt' => $lapangan->nama_lapangan
                            ]) ?>
                        <?php else: ?>
                            <div style="height: 400px; background: #ccc; display: flex; align-items: center; justify-content: center;">
                                <em>Gambar tidak tersedia</em>
                            </div>
                        <?php endif; ?>

                        <div class="lapangan-overlay">
                            <h5><?= Html::encode($lapangan->nama_lapangan) ?></h5>
                            <p><?= Html::encode($lapangan->lokasi) ?></p>
                            <p>Harga: Rp<?= number_format($lapangan->harga, 0, ',', '.') ?></p>
                            <div class="lapangan-buttons">
                                <a href="<?= Url::to(['booking/calendar', 'id' => $lapangan->id]) ?>" class="btn-outline-custom">
                                    &#9654; Lihat Ketersediaan
                                </a>
                                <?php if (Yii::$app->user->isGuest): ?>
                                    <a href="<?= Url::to(['site/login']) ?>" class="btn-solid-custom">
                                        🎟️ Booking
                                    </a>
                                <?php else: ?>
                                    <a href="<?= Url::to(['booking/index', 'id' => $lapangan->id]) ?>" class="btn-solid-custom">
                                        🎟️ Booking
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.scroll-card');

        const isInViewport = (el, offset = 100) => {
            const rect = el.getBoundingClientRect();
            return rect.top <= (window.innerHeight || document.documentElement.clientHeight) - offset;
        };

        const runScrollAnimation = () => {
            cards.forEach(card => {
                if (isInViewport(card)) {
                    card.classList.add('visible');
                }
            });
        };

        window.addEventListener('scroll', runScrollAnimation);
        runScrollAnimation(); // jalankan saat load
    });
</script>
