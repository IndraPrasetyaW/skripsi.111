<?php

use yii\helpers\Html;

/* @var $this yii\web\View */

$this->title = 'Informasi Admin';
$this->params['breadcrumbs'][] = $this->title;
$this->registerCssFile('@web/css/admin.css', ['depends' => [yii\bootstrap5\BootstrapAsset::class]]);

?>
<style>
    /* admin.css */

    body {
        font-family: Arial, sans-serif;
        background-color: #e0e0e0; /* Latar belakang abu-abu yang lebih gelap */
    }

    .admin-info {
        color: #000; /* Teks hitam */
    }

    /* Heading */
    h1 {
        font-size: 2.5rem;
        font-weight: bold;
        color: #000; /* Warna teks hitam */
    }

    h2, h3 {
        color: #000; /* Warna heading hitam */
    }

    /* Section Styling */
    .admin-info .text-uppercase {
        letter-spacing: 1px;
    }

    /* Styling untuk bagian Visi dan Misi GOR */
    .vision-mission {
        padding: 1.5rem;
        background-color: #f9f9f9; /* Background abu-abu muda */
        border-radius: 8px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.05);
        color: #333; /* Warna teks */
    }

    .vision-mission h2 {
        color: #28a745; /* Warna hijau untuk judul */
        font-size: 1.8rem;
        font-weight: bold;
    }

    .vision-mission h3 {
        color: #333; /* Warna teks hitam untuk subjudul */
        margin-top: 1.5rem;
        font-size: 1.5rem;
        font-weight: bold;
    }

    .vision-mission p {
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 1rem;
        color: black;
    }

    .vision-mission ul {
        list-style-type: none; /* Menghilangkan bullet point */
        padding: 0;
    }

    .vision-mission ul li {
        font-size: 1rem;
        line-height: 1.6;
        color: #333; /* Warna teks untuk misi */
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .vision-mission ul li i {
        color: #ffc107; /* Warna ikon ceklis */
        margin-right: 10px;
        font-size: 1.2rem;
    }


    /* Text Styling */
    .text-primary {
        color: #000; /* Hitam */
    }

    .text-success {
        color: #000; /* Hitam */
    }

    .text-info {
        color: #000; /* Hitam */
    }

    .text-danger {
        color: #000; /* Hitam */
    }

    .text-warning {
        color: #000; /* Hitam */
    }

    /* Image Styling */
    .img-fluid {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .shadow {
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* List Styling */
    .list-unstyled {
        padding-left: 0;
    }

    .list-unstyled li {
        font-size: 1rem;
        padding: 0.5rem 0;
        display: flex;
        align-items: center;
        color: #000; /* Warna teks hitam dalam list */
    }

    .list-unstyled li i {
        margin-right: 10px;
        font-size: 1.2rem;
        color: #000; /* Warna ikon hitam */
    }

    /* Google Map Styling */
    .gor-location iframe {
        border: 1px solid #ddd;
        border-radius: 8px;
        width: 100%;
        height: 400px;
    }

    /* Contact Section */
    .contact-admin p {
        margin-bottom: 1rem;
        color: white;
    }

    .contact-admin ul li i {
        color: #000; /* Icon color for contact details */
    }


</style>
<div class="admin-info container py-5">
    <h1 class="text-center mb-4"><?= Html::encode($this->title) ?></h1>

    <!-- Tentang Admin -->
    <div class="row mb-5">
        <div class="col-lg-6">
            <h2 class="text-uppercase text-primary">Tentang Admin</h2>
            <p>Admin kami bertugas untuk mengelola dan memastikan pengalaman penyewa lapangan gor badminton berjalan dengan baik. Dengan pengalaman yang memadai, admin siap membantu Anda dalam segala hal terkait sewa lapangan.</p>
        </div>
        <div class="col-lg-6 text-center">
            <img src="<?= Yii::getAlias('@web/template/img/gor.jpg') ?>" class="img-fluid rounded shadow" alt="Admin" style="max-width: 300px; height: auto;">
        </div>
    </div>

    <!-- Visi dan Misi GOR -->
    <div class="vision-mission mb-5">
        <h2 class="text-uppercase text-success">Visi dan Misi GOR</h2>
        <h3 class="mt-4">Visi:</h3>
        <p>Menjadi pusat olahraga badminton terbaik di daerah ini, yang menyediakan fasilitas dan layanan berkualitas untuk semua kalangan.</p>

        <h3 class="mt-3">Misi:</h3>
        <ul class="list-unstyled">
            <li><i class="bi bi-check-circle-fill text-warning"></i> Menyediakan lapangan yang bersih dan nyaman untuk berolahraga.</li>
            <li><i class="bi bi-check-circle-fill text-warning"></i> Mengembangkan program pelatihan dan acara kompetisi untuk meningkatkan kualitas pemain.</li>
            <li><i class="bi bi-check-circle-fill text-warning"></i> Menyediakan layanan pelanggan yang ramah dan responsif.</li>
        </ul>
    </div>

    <!-- Lokasi GOR -->
    <div class="gor-location mb-5">
        <h2 class="text-uppercase text-info">Lokasi GOR</h2>
        <div class="row">
            <div class="col-lg-6">
                <p>GOR terletak di Jl. Tulang Bawang Sel. No.26, Kadipiro, Kec. Banjarsari, Kota Surakarta, Jawa Tengah 57136. Kami mudah diakses dengan transportasi umum dan memiliki parkir yang cukup untuk pengunjung.</p>
            </div>
            <div class="col-lg-6">
                <!-- Masukkan peta atau gambar lokasi -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.375035558972!2d110.81359007500232!3d-7.534011492479236!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a16aef3f5fd25%3A0x901de3bca01ebcf4!2sITS%20PKU%20Muhammadiyah%20Surakarta!5e0!3m2!1sid!2sid!4v1728373886601!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>

    <!-- Kontak Admin -->
    <div class="contact-admin">
        <h2 class="text-uppercase text-danger">Kontak Admin</h2>
        <p>Jika Anda memiliki pertanyaan atau membutuhkan bantuan lebih lanjut, silakan hubungi kami melalui:</p>
        <ul class="list-unstyled">
            <li><i class="bi bi-envelope-fill text-white"></i> Nama : Jamali</li>
            <li><i class="bi bi-telephone-fill text-white"></i> Telepon: 0813-2813-8606</li>
            <li><i class="bi bi-whatsapp text-white"></i> WhatsApp: 0813-2813-8606</li>
        </ul>
    </div>
</div>
