<?php
use yii\helpers\Html;

$this->title = 'Event Badminton';
$this->registerCssFile('@web/css/event.css', ['depends' => [\yii\bootstrap5\BootstrapAsset::className()]]);
?>
<style>
    /* event.css */

    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
    }

    .landing-page {
        color: #333;
    }

    /* Hero Section */
    .hero {
        background-image: url('@web/template/img/hero-background.jpg'); /* Ganti dengan gambar latar belakang hero */
        background-size: cover;
        background-position: center;
        padding: 100px 0;
        color: #fff;
        text-align: center;
    }

    .hero-content h1 {
        font-size: 3rem;
        font-weight: bold;
    }

    .hero-content p {
        font-size: 1.25rem;
        margin: 20px 0;
    }

    .hero .btn-primary {
        background-color: #ff5733;
        border: none;
        padding: 10px 20px;
        font-size: 1rem;
    }

    /* Events Section */
    #events {
        padding: 50px 0;
    }

    .card {
        border: none;
        margin-bottom: 30px;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
    }

    .card-img-top {
        border-radius: 5px 5px 0 0;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: bold;
        color: #333;
    }

    .card-text {
        font-size: 0.95rem;
        color: #555;
    }

    .card .btn-primary {
        background-color: #007bff;
        font-size: 0.9rem;
    }

    /* Footer */
    footer {
        padding: 20px;
        background-color: #333;
        color: #fff;
    }

    footer a.btn-secondary {
        color: #fff;
        background-color: #6c757d;
        border: none;
        padding: 10px 20px;
    }

</style>
<div class="landing-page">
    <header class="hero">
        <div class="hero-content">
            <h1>Event Badminton di GOR Badminton Kampus</h1>
            <p>Ikuti turnamen seru dan tingkatkan kemampuan bulutangkis Anda!</p>
            <a href="#events" class="btn btn-primary">Lihat Event</a>
        </div>
    </header>

    <section id="events" class="container my-5">
        <div class="row">
            <!-- Event 1 -->
            <div class="col-md-4">
                <div class="card shadow">
                    <?= Html::img('@web/template/img/lomba antar kampus.jpeg', ['class' => 'card-img-top', 'alt' => 'Event 1']) ?>
                    <div class="card-body">
                        <h5 class="card-title">Badminton Championship Antar Kampus</h5>
                        <p class="card-text">Turnamen tahunan yang mempertemukan atlet bulutangkis terbaik dari berbagai universitas.</p>
                        <a href="#" class="btn btn-primary">Info Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="col-md-4">
                <div class="card shadow">
                    <?= Html::img('@web/template/img/lomba antar daerah.jpeg', ['class' => 'card-img-top', 'alt' => 'Event 2']) ?>
                    <div class="card-body">
                        <h5 class="card-title">Turnamen Badminton Lokal</h5>
                        <p class="card-text">Ajang kompetisi untuk komunitas dan pecinta bulutangkis di tingkat daerah.</p>
                        <a href="#" class="btn btn-primary">Info Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="col-md-4">
                <div class="card shadow">
                    <?= Html::img('@web/template/img/lomba amal.jpeg', ['class' => 'card-img-top', 'alt' => 'Event 3']) ?>
                    <div class="card-body">
                        <h5 class="card-title">Lomba Badminton Amal</h5>
                        <p class="card-text">Acara untuk menggalang dana bagi kegiatan sosial.</p>
                        <a href="#" class="btn btn-primary">Info Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center my-4">
        <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
    </footer>
</div>
